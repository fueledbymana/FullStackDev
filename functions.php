<?php

function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["level_name"] === $level
    );
}


function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["duration_weeks"]) . ")",
        $courses
    );
}


function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int)$course["duration_weeks"],
        0
    );
}


function formatDuration($duration) {
    if ($duration == 1) {
        return $duration . " week";
    }

    return $duration . " weeks";
}

?>
