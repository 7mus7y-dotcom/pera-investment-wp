#!/usr/bin/env bash
set -euo pipefail

usage() {
    printf 'Usage: bash scripts/sync-fastcomet.sh [--apply]\n'
    printf 'Sync the checked-out commit to Pera Investment on FastComet. Default: preview.\n'
}

if (( $# > 1 )); then
    usage >&2
    exit 2
fi

case "${1:-}" in
    '') sync_options=(--dry-run) ;;
    --apply) sync_options=() ;;
    -h|--help) usage; exit 0 ;;
    *) usage >&2; exit 2 ;;
esac

repo_root=$(git -C "$(dirname "${BASH_SOURCE[0]}")" rev-parse --show-toplevel)
site_root=/home/d21882/perainvestment.com
theme_path=wp-content/themes/pera-investment
plugin_path=wp-content/plugins/pera-investment-fields

if [[ "$(realpath -e "$site_root")" != "$site_root" ||
      ! -f "$site_root/wp-config.php" ||
      "$(wp --path="$site_root" config get DB_NAME)" != d21882_perainvest ]]; then
    printf 'Could not verify the Pera Investment install at %s.\n' "$site_root" >&2
    exit 1
fi

revision=$(git -C "$repo_root" rev-parse HEAD)
for entry in "$theme_path/style.css" "$plugin_path/pera-investment-fields.php"; do
    if ! git -C "$repo_root" cat-file -e "$revision:$entry" 2>/dev/null; then
        printf 'Missing %s in %s.\n' "$entry" "$revision" >&2
        exit 1
    fi
done

for path in "$theme_path" "$plugin_path"; do
    destination="$site_root/$path"
    if [[ ! -d "$(dirname "$destination")" ||
          "$(realpath -m "$destination")" != "$destination" ]]; then
        printf 'Unexpected deployment destination: %s\n' "$destination" >&2
        exit 1
    fi
done

export_dir=$(mktemp -d)
trap 'rm -rf -- "$export_dir"' EXIT
git -C "$repo_root" archive "$revision" "$theme_path" "$plugin_path" | tar -xf - -C "$export_dir"

for path in "$theme_path" "$plugin_path"; do
    destination="$site_root/$path/"
    printf 'Syncing %s to %s\n' "$revision" "$destination"
    rsync -rlp --checksum --chmod=D755,F644 --itemize-changes --delay-updates --delete-delay "${sync_options[@]}" -- \
        "$export_dir/$path/" "$destination"
done
