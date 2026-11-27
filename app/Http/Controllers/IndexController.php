<?php

namespace App\Http\Controllers;

use App\Models\Roulette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class IndexController extends Controller
{
    public function show()
    {
        $data = [
            /*[
                'name' => 'TaroBot',
                'img' => Storage::url('index/tarobot.png'),
                'url' => 'https://t.me/rus_taro_bot'
            ],*/
            [
                'name' => 'Рандом Бот',
                'img' => /*Storage::url('index/randombot.png')*/'storage/index/randombot.png',
                'url' => 'https://t.me/RandomniyPostBot'
            ],
        ];
        return Inertia::render('IndexPage', compact('data'));
    }

    public function showWebAppPage(Request $request)
    {
        return Inertia::render('MainPage', []);
    }

    public function showRoulettePage(Request $request)
    {
        return Inertia::render('RoulettePage', []);
    }

    public function showProfilePage(Request $request)
    {
        return Inertia::render('ProfilePage', []);
    }
    public function showPaymentPage(Request $request)
    {
        $roulettePrice = Roulette::PRICE;
        return Inertia::render('PaymentPage', compact('roulettePrice'));
    }

    public function showUploadPage(Request $request)
    {
        return Inertia::render('UploadPage', []);
    }

    public function showAdminPage(Request $request)
    {
        return Inertia::render('AdminPage', []);
    }
}
