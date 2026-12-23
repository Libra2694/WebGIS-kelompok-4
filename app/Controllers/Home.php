<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'judul' => 'Dashboard',
            'page' => 'v_dashboard'
        ];
        return view('v-template', $data);
    }
    
    public function ViewMap()
    {
        $data = [
            'judul' => 'View Map',
            'page' => 'v_view_map'
        ];
        return view('v-template', $data);
    }
    public function BaseMap()
    {
        $data = [
            'judul' => 'Base Map',
            'page' => 'v_base_map'
        ];
        return view('v-template', $data);
    }

    public function Marker()
    {
        $data = [
            'judul' => 'Marker Sebaran Kebun Kelapa',
            'page' => 'v_marker'
        ];
        return view('v-template', $data);
    }

    public function Polygon()
    {
        $data = [
            'judul' => 'Polygon & Produktivitas Kelapa',
            'page' => 'v_polygon'
        ];
        return view('v-template', $data);
    }

    public function GeoJSON()
    {
        $data = [
            'judul' => 'GeoJSON Wilayah Kelapa Jambi',
            'page' => 'v_geojson'
        ];
        return view('v-template', $data);
    }
}
