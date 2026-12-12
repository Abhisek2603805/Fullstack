<?php
// functions.php - only functions here (no HTML, no data, no output)

// 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// keep only the courses which have the given level
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// make a list of text lines like "HTML Basics (4 weeks)"
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );
}

// add up the weeks of all courses
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
