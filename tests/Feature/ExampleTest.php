<?php

it('redirects guests to login from the protected movie catalog', function () {
    $this->get('/')->assertRedirect(route('login'));
});
