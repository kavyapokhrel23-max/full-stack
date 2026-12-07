<?php


function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}


function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . formatDuration((int) $course["category"]["Length"]) . ")",
    $courses
  );

}

function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}

fucntion returnArray($arr){
  return array_map(
    fn($row)=> $course[1],$arr)
}

$arr = [1,2,3]
$new_arr = returnArray($arr)

echo $new_arr