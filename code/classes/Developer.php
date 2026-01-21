<?php
class Developer extends Endpoint {
    protected function get() {
        echo json_encode([
            'student_id' => 'w23012940',
            'name' => 'William Paul Doney'
        ]);
    }
}