<?php

it('home responds 200', function () {
    $this->get('/')->assertOk();
});
