<?php

test('the PWA manifest, service worker and offline page are available', function () {
    expect(public_path('manifest.json'))->toBeFile()
        ->and(public_path('sw.js'))->toBeFile()
        ->and(public_path('offline.html'))->toBeFile();

    $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);

    expect($manifest['name'])->toContain('Room Kharcha')
        ->and($manifest['display'])->toBe('standalone')
        ->and($manifest['start_url'])->toBe('/');

    foreach ($manifest['icons'] as $icon) {
        expect(public_path(ltrim($icon['src'], '/')))->toBeFile();
    }
});

test('pages link the manifest and register the service worker', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('rel="manifest"', false)
        ->assertSee('/sw.js', false);
});
