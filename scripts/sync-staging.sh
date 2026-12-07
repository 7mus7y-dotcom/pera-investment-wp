#!/usr/bin/env bash
set -euo pipefail

usage() {
    printf 'Usage: bash scripts/sync-staging.sh [--apply]\n'
    printf 'Sync the checked-out commit to WP Engine staging. Default: preview.\n'
}

case "${1:-}" in
    '') sync_options=(--dry-run) ;;
    --apply) sync_options=() ;;
    -h|--help) usage; exit 0 ;;
    *) usage >&2; exit 2 ;;
esac
if (( $# > 1 )); then
    usage >&2
    exit 2
fi

repo_root=$(git -C "$(dirname "${BASH_SOURCE[0]}")" rev-parse --show-toplevel)
remote=perainvestmstg@perainvestmstg.ssh.wpengine.net
ssh_key=${WPE_SSH_KEY:-$HOME/.ssh/wpengine_ed25519}
theme_path=wp-content/themes/pera-investment

revision=$(git -C "$repo_root" rev-parse HEAD)
if ! git -C "$repo_root" cat-file -e "$revision:$theme_path/style.css" 2>/dev/null; then
    printf 'The theme has not been committed at %s in %s.\n' "$theme_path" "$revision" >&2
    exit 1
fi

export_dir=$(mktemp -d)
trap 'rm -rf -- "$export_dir"' EXIT
git -C "$repo_root" archive "$revision" "$theme_path" | tar -xf - -C "$export_dir"

# Resolve the site alias on the server and reject a redirected theme destination.
destination=$(ssh -i "$ssh_key" -o IdentitiesOnly=yes "$remote" '
    set -eu
    root=$(realpath -e /sites/perainvestmstg)
    target="$root/wp-content/themes/pera-investment"
    test -f "$root/wp-config.php"
    test -d "$root/wp-content/themes"
    test "$(realpath -m "$target")" = "$target"
    printf "%s\\n" "$target"
')
if [[ "$destination" != /nas/content/live/perainvestmstg/wp-content/themes/pera-investment &&
      "$destination" != /sites/perainvestmstg/wp-content/themes/pera-investment ]]; then
    printf 'Unexpected staging path: %s\n' "$destination" >&2
    exit 1
fi

printf -v ssh_command 'ssh -i %q -o IdentitiesOnly=yes' "$ssh_key"
printf 'Syncing %s to %s:%s\n' "$revision" "$remote" "$destination"
rsync -rlt --itemize-changes --delete -e "$ssh_command" "${sync_options[@]}" -- \
    "$export_dir/$theme_path/" "$remote:$destination/"
