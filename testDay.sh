#!/bin/bash

set -u

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
source "${SCRIPT_DIR}/aoc-common.sh"

print_usage() {
    echo "Usage:"
    echo "  $0 [year]             Run all tests for [year] (defaults to current year)"
    echo "  $0 <day> [year]       Run tests for <day> (1-25) in [year] (defaults to current year)"
}

DAY=""
YEAR=""

if [ $# -eq 0 ]; then
    YEAR=$(date +%Y)
elif [ $# -eq 1 ]; then
    # If a 4-digit year is passed as the single argument, run all tests for that year
    if [[ "$1" =~ ^[0-9]{4}$ ]]; then
        YEAR=$1
    else
        DAY=$1
        YEAR=$(date +%Y)
        validate_day "$DAY" || exit 1
    fi
elif [ $# -eq 2 ]; then
    DAY=$1
    YEAR=$2
    validate_day "$DAY" || exit 1
    validate_year "$YEAR" || exit 1
else
    echo "Error: Too many arguments."
    print_usage
    exit 1
fi

CONTAINER_NAME=$(get_container_name)

if [ -n "$DAY" ]; then
    echo "Running PHPUnit tests for Year ${YEAR}, Day ${DAY} in container ${CONTAINER_NAME}:"
    docker exec "$CONTAINER_NAME" vendor/bin/phpunit --filter "day${DAY}"
else
    echo "Running all PHPUnit tests for Year ${YEAR} in container ${CONTAINER_NAME}:"
    docker exec "$CONTAINER_NAME" vendor/bin/phpunit
fi