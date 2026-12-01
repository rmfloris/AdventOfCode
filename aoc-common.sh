#!/bin/bash

validate_day() {
    local day=$1

    if ! [[ "$day" =~ ^[0-9]+$ ]]; then
        echo "Error: Day must be a number."
        return 1
    fi

    if (( day < 1 || day > 25 )); then
        echo "Error: Day must be between 1 and 25."
        return 1
    fi

    return 0
}

validate_year() {
    local year=$1

    if ! [[ "$year" =~ ^[0-9]{4}$ ]]; then
        echo "Error: Year must be a 4-digit number."
        return 1
    fi

    return 0
}

replace_placeholders() {
    local day=$1
    local year=$2
    local input_file=$3
    local output_file=$4

    sed -e "s/{:day}/${day}/g" -e "s/{:year}/${year}/g" "$input_file" > "$output_file"
}

get_container_name() {
    echo "${AOC_CONTAINER_PREFIX:-AdventOfCode}"
}