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
plugin_path=wp-content/plugins/pera-investment-fields

revision=$(git -C "$repo_root" rev-parse HEAD)
for entry in "$theme_path/style.css" "$plugin_path/pera-investment-fields.php"; do
    if ! git -C "$repo_root" cat-file -e "$revision:$entry" 2>/dev/null; then
        printf 'Missing %s in %s.\n' "$entry" "$revision" >&2
        exit 1
    fi
done

export_dir=$(mktemp -d)
trap 'rm -rf -- "$export_dir"' EXIT
git -C "$repo_root" archive "$revision" "$theme_path" "$plugin_path" | tar -xf - -C "$export_dir"

printf 'Checking the WP Engine staging connection...\n'
site_root=$(ssh -i "$ssh_key" -o IdentitiesOnly=yes "$remote" bash -s <<'CHECK_STAGING'
    set -eu
    root=$(realpath -e /sites/perainvestmstg)
    test -f "$root/wp-config.php"
    for path in wp-content/themes/pera-investment wp-content/plugins/pera-investment-fields; do
        target="$root/$path"
        test -d "$(dirname "$target")"
        test "$(realpath -m "$target")" = "$target"
    done
    printf "%s\n" "$root"
CHECK_STAGING
)
if [[ "$site_root" != /nas/content/live/perainvestmstg &&
      "$site_root" != /sites/perainvestmstg ]]; then
    printf 'Unexpected staging path: %s\n' "$site_root" >&2
    exit 1
fi

printf -v ssh_command 'ssh -i %q -o IdentitiesOnly=yes' "$ssh_key"
for path in "$theme_path" "$plugin_path"; do
    destination="$remote:$site_root/$path/"
    printf 'Syncing %s to %s\n' "$revision" "$destination"
    # Git archives give every file the commit timestamp. Compare content so
    # unchanged files keep their deployed mtime, including cache-busted assets.
    rsync -rlp --checksum --chmod=D775,F664 --itemize-changes --delete -e "$ssh_command" "${sync_options[@]}" -- \
        "$export_dir/$path/" "$destination"
done
