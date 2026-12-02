#!/bin/bash

set -u

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
source "${SCRIPT_DIR}/aoc-common.sh"

print_usage() {
    echo "Usage:"
    echo "  $0 <day> [year] [1|2|both] [--sample]"
    echo "  Example: $0 1 2026 1 --sample"
}

if [ $# -lt 1 ]; then
    print_usage
    exit 1
fi

DAY="$1"
YEAR="${2:-$(date +%Y)}"
PART="both"
USE_SAMPLE="false"

shift
if [ $# -gt 0 ] && [[ "$1" =~ ^[0-9]{4}$ ]]; then
    shift
fi

for arg in "$@"; do
    case "$arg" in
        1|2|both)
            PART="$arg"
            ;;
        --sample|-s)
            USE_SAMPLE="true"
            ;;
        *)
            echo "Error: Unknown option '$arg'."
            print_usage
            exit 1
            ;;
    esac
done

validate_day "$DAY" || exit 1
validate_year "$YEAR" || exit 1

CONTAINER_NAME=$(get_container_name)
SAMPLE_ARG=$([ "$USE_SAMPLE" = "true" ] && echo "true" || echo "false")

PHP_CODE=$(cat <<EOF
require_once '/app/tests/bootstrap.php';
\$solver = new \\day${DAY}\\Day${DAY}(${SAMPLE_ARG});
if ('${PART}' === '1' || '${PART}' === 'both') {
    echo 'Part 1: ' . \$solver->part1() . PHP_EOL;
}
if ('${PART}' === '2' || '${PART}' === 'both') {
    echo 'Part 2: ' . \$solver->part2() . PHP_EOL;
}
EOF
)

docker exec "$CONTAINER_NAME" php -r "$PHP_CODE"