#!/bin/bash

set -u

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
source "${SCRIPT_DIR}/aoc-common.sh"

if [ $# -lt 1 ] || [ $# -gt 2 ]; then
    echo "Error: Invalid number of arguments."
    echo "Usage: $0 <day_number> [year]"
    echo "Day number must be between 1 and 25."
    exit 1
fi

DAY=$1
YEAR=${2:-$(date +%Y)}

if ! validate_day "$DAY"; then
    exit 1
fi

if ! validate_year "$YEAR"; then
    exit 1
fi

BASE_SOURCE_DIR="./BaseFiles"
YEAR_ROOT="src/${YEAR}"

# Format: "source_file:relative_dest_dir:output_filename"
FILES_TO_COPY=(
    "Day.php.skeleton:day${DAY}:day${DAY}.php"
    "dayTest.php.skeleton:tests/Day${DAY}:day${DAY}Test.php"
    "input.sample.txt:input/sample:day${DAY}.txt"
    "input.sample.txt:input:day${DAY}.txt"
)

for file_info in "${FILES_TO_COPY[@]}"; do
    IFS=':' read -r source_file dest_rel_dir output_filename <<< "$file_info"

    source_path="${BASE_SOURCE_DIR}/${source_file}"
    dest_dir_path="${YEAR_ROOT}/${dest_rel_dir}"
    dest_file_path="${dest_dir_path}/${output_filename}"

    if [ ! -f "$source_path" ]; then
        echo "Warning: Source file ${source_path} does not exist. Skipping."
        continue
    fi

    mkdir -p "$dest_dir_path"

    if replace_placeholders "$DAY" "$YEAR" "$source_path" "$dest_file_path"; then
        echo "Successfully processed ${source_file} -> ${dest_file_path}"
    else
        echo "Error: Failed to process ${source_file}"
        exit 1
    fi
done

# Retrieve puzzle input into the year folder
REMOTE_URL="https://adventofcode.com/${YEAR}/day/${DAY}/input"
LOCAL_INPUT_DIR="${YEAR_ROOT}/input"
LOCAL_SAVE_PATH="${LOCAL_INPUT_DIR}/day${DAY}.txt"

mkdir -p "$LOCAL_INPUT_DIR"

echo "Script completed successfully for Year ${YEAR}, Day ${DAY}."