<?php

it('generates public HTTPS asset URLs behind the deployment proxy', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '172.20.0.1'])
        ->withHeaders([
            'X-Forwarded-Host' => 'webflix.example.test',
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Port' => '443',
        ])
        ->get('/login')
        ->assertOk()
        ->assertSee('https://webflix.example.test/assets/css/login.css', false);
});

it('ignores forwarded hosts from other Docker peers', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '172.21.0.2'])
        ->withHeaders([
            'Host' => 'webflix.example.test',
            'X-Forwarded-Host' => 'attacker.example.test',
            'X-Forwarded-Proto' => 'https',
        ])
        ->get('/login')
        ->assertOk()
        ->assertDontSee('attacker.example.test', false);
});

it('ships a compact login background rather than the full PNG', function () {
    $css = file_get_contents(public_path('assets/css/login.css'));
    expect($css)->toContain('BgLogin.webp');
    expect(filesize(public_path('assets/img/BgLogin.webp')))->toBeLessThan(500_000);
});
