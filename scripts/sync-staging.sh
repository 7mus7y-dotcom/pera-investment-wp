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
site_root=$(realpath -e /sites/perainvestmstg)
theme_path=wp-content/themes/pera-investment
destination="$site_root/$theme_path"

if [[ ! -f "$site_root/wp-config.php" ||
      ! -d "$site_root/wp-content/themes" ||
      "$(realpath -m "$destination")" != "$destination" ]]; then
    printf 'Expected the WordPress staging theme path at %s.\n' "$destination" >&2
    exit 1
fi

revision=$(git -C "$repo_root" rev-parse HEAD)
if ! git -C "$repo_root" cat-file -e "$revision:$theme_path/style.css" 2>/dev/null; then
    printf 'The staged theme has not been committed at %s in %s.\n' "$theme_path" "$revision" >&2
    exit 1
fi

export_dir=$(mktemp -d)
trap 'rm -rf -- "$export_dir"' EXIT
git -C "$repo_root" archive "$revision" "$theme_path" | tar -xf - -C "$export_dir"

printf 'Syncing %s to %s\n' "$revision" "$destination"
rsync -rlt --itemize-changes --delete "${sync_options[@]}" -- \
    "$export_dir/$theme_path/" "$destination/"
