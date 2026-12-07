<?php

function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $category) {
    $result = [];

    foreach ($courses as $course) {
        if ($course["category"] == $category) {
            $result[] = $course;
        }
    }

    return $result;
}

function getCourseSummaries($courses) {
    $summaries = [];

    foreach ($courses as $course) {
        $summaries[] = $course["title"] . " (" . $course["length"] . ")";
    }

    return $summaries;
}

function getTotalWeeks($courses) {
    $total = 0;

    foreach ($courses as $course) {
        $total += (int) $course["length"];
    }

    return $total;
}
