<?php

test('the application redirects root to equipments index', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('equipments.index'));
});
