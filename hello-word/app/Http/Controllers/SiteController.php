<?php

namespace App\Http\Controllers;


class SiteController extends Controller
{
    public function home()
    {
        $mostrarRodape = true;
        $userType = 'admin';
        return view("home", ["mostrarRodape" => $mostrarRodape, "userType" => $userType]);
    }

    public function services()
    {
        $services = [
            ['name' => 'Serviço 1', 'description' => "Descrição de serviço 01"],
            ['name' => 'Serviço 1', 'description' => "Descrição de serviço 02"],

            ['name' => 'Serviço 1', 'description' => "Descrição de serviço 03"]
        ];
        $repeticoes = 7;
        return view("services", ['titulo' => "Meu site de serviços - " . rand(0, 10), "services" => $services]);
    }
    public function contact()
    {
        $data = ['data' => date("d/m/y")];
        return view("contact", $data);
    }
}
