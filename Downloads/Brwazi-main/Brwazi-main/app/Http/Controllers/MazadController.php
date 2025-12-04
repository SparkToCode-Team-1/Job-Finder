<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MazadController extends Controller
{
    public function index()
    {
        return view("mazadViwes.index");
    }

    public function show($id)
    {
        // Demo static data (replace later with real model)
        $endAt = now()->addHours(2)->addMinutes(14)->addSeconds(34); // sample countdown
        $auction = [
            'id' => $id,
            'title' => 'سيدات القمر',
            'artist' => 'أحمد زايد الهروي',
            'image' => 'mazad5.png',
            'status' => 'مباشر الآن',
            'base_price' => 2300,
            'currency' => 'ريال',
            'highest_bid' => 2450,
            'bidders_count' => 12,
            'size' => '313 سم',
            'year' => 2025,
            'type' => 'زيت على قماش',
            'condition' => 'ممتازة',
            'description' => 'لوحة فنية مميزة ذات حضور بصري متوازن وتفاصيل دقيقة تجذب الانتباه وتشجع على الاقتناء ضمن الأعمال النادرة.',
            'end_at' => $endAt->toIso8601String(),
            'min_increment' => 50,
        ];

        // recent bids (descending newest first)
        $bids = [
            ['user' => 'محمد الخ***', 'amount' => 2450, 'time_ago' => 'قبل 4 دقائق'],
            ['user' => 'أحمد الم***', 'amount' => 2300, 'time_ago' => 'قبل ساعة'],
            ['user' => 'سلمى اله***', 'amount' => 2250, 'time_ago' => 'قبل يوم'],
        ];

        return view('mazadViwes.show', compact('auction', 'bids'));
    }
}
