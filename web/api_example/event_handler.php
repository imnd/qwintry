<?php
$data = json_decode(file_get_contents("php://input"));
$model = $data->model;
if ($data->eventType == 'incoming-create') {
    // process incoming create event
} else if ($data->eventType == 'xxx-yyy') {
    // process xxx yyy event
}
