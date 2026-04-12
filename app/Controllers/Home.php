<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $demoImage = base_url('assets/images/products/product.jpg');

        $products = [
            [
                'name'    => 'EnvSense Pro',
                'tagline' => 'Temperature, humidity, and air quality in one compact node.',
                'image'   => $demoImage,
                'badge'   => 'Sensor',
            ],
            [
                'name'    => 'MeshLink Gateway',
                'tagline' => 'Edge routing with offline queueing and TLS to the cloud.',
                'image'   => $demoImage,
                'badge'   => 'Gateway',
            ],
            [
                'name'    => 'ClearView NX',
                'tagline' => '4K-ready camera module with on-device motion regions.',
                'image'   => $demoImage,
                'badge'   => 'Camera',
            ],
            [
                'name'    => 'PulseDrive Actuator',
                'tagline' => 'Industrial relay pack for HVAC, shutters, and pumps.',
                'image'   => $demoImage,
                'badge'   => 'Actuator',
            ],
            [
                'name'    => 'FleetCare Bundle',
                'tagline' => 'Starter kit: 2 sensors, 1 gateway, 12 months cloud.',
                'image'   => $demoImage,
                'badge'   => 'Bundle',
            ],
            [
                'name'    => 'Atlas Telemetry SIM',
                'tagline' => 'Multi-carrier LTE data for remote gateways.',
                'image'   => $demoImage,
                'badge'   => 'Connectivity',
            ],
        ];

        return view('home', ['products' => $products]);
    }
}
