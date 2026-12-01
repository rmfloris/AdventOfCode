# Advent of Code 2025

# How to....

- build the container by running `docker-compose build --no-cache`
- start the cotainer by running `docker-compose up -d`
  <!-- - login into the container `docker exec -it AdventOfCode2025 bash` -->
- install the various packages in the container by `docker exec AdventOfCode composer install`
  <!-- - once in the container `phpunit` and `phpstan` are available to run tests -->
- run ./testDay # to run test for a specific day

For daily creation of the files and setup:

- ./createDay.sh #dayNumber #yearNumber
  This will create the base class, test file and retrieves the input files from the source.

- ./testDay.sh #dayNumber
  This will test the specific day

# Common functions

In the Day class the following functions are available:

- loadData() --> retrieves the input and maps it into an array
  In other files there are helper functions and queue functions that can be reused.
