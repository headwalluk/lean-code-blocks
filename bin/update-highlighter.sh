#!/bin/bash
#
# Fetch the pinned tempest/highlight release and bundle it in lib/tempest-highlight/,
# under this plugin's namespace. See docs/developers/bundled-library.md.
#
# Usage: bin/update-highlighter.sh

set -euo pipefail

LIBRARY_VERSION='2.30.0'
LIBRARY_COMMIT='fca3aa7803709df398e287361fab9fc7e59dcff6'
LIBRARY_REPOSITORY='https://github.com/tempestphp/highlight.git'

PLUGIN_PATH="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
TARGET_PATH="${PLUGIN_PATH}/lib/tempest-highlight"
WORK_PATH="$(mktemp -d)"
trap 'rm -rf "${WORK_PATH}"' EXIT

git -c advice.detachedHead=false clone --quiet --depth 1 --branch "${LIBRARY_VERSION}" "${LIBRARY_REPOSITORY}" "${WORK_PATH}/download"

FETCHED_COMMIT="$(git -C "${WORK_PATH}/download" rev-parse HEAD)"
if [ "${FETCHED_COMMIT}" != "${LIBRARY_COMMIT}" ]; then
	echo "Commit mismatch for ${LIBRARY_VERSION}: expected ${LIBRARY_COMMIT}, got ${FETCHED_COMMIT}" >&2
	exit 1
fi

# Parts that need other packages, and theme files the plugin doesn't use.
SOURCE_PATH="${WORK_PATH}/download/src"
rm -r "${SOURCE_PATH}/CommonMark" "${SOURCE_PATH}/Languages/Ellison" "${SOURCE_PATH}/Themes/Css"

find "${SOURCE_PATH}" -name '*.php' -exec sed -i 's/Tempest\\Highlight/Lean_Code_Blocks\\Tempest\\Highlight/g' {} +

# Remove the author markup ({+ +}, {_ _}, {:class: :}), which alters real code.
BASE_LANGUAGE_FILE="${SOURCE_PATH}/Languages/Base/BaseLanguage.php"
sed -i -E '/new (Blur|Emphasize|Strong|CustomClass|Addition|Deletion)Injection\(\),/d' "${BASE_LANGUAGE_FILE}"
if grep -q 'new [A-Za-z]*Injection()' "${BASE_LANGUAGE_FILE}"; then
	echo 'BaseLanguage has an injection this script does not know about. Check it before bundling.' >&2
	exit 1
fi

rm -rf "${TARGET_PATH}"
mkdir -p "${TARGET_PATH}"
cp -R "${SOURCE_PATH}" "${TARGET_PATH}/src"
cp "${WORK_PATH}/download/LICENCE.md" "${TARGET_PATH}/LICENCE.md"
printf 'tempest/highlight %s\n%s\n%s\nModified by bin/update-highlighter.sh: namespace changed, unused parts and author markup removed.\n' \
	"${LIBRARY_VERSION}" "${LIBRARY_COMMIT}" "${LIBRARY_REPOSITORY}" > "${TARGET_PATH}/VERSION.txt"

echo "Bundled tempest/highlight ${LIBRARY_VERSION} in lib/tempest-highlight/"
