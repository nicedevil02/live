@extends('layouts.public')

@section('title', 'قوانین و شرایط استفاده از خدمات | طلالایو')
@section('meta_description', 'موافقت‌نامه استفاده از خدمات و شرایط خرید اشتراک سامانه ابری تابلوی هوشمند طلافروشی طلالایو، ضمانت بازگشت وجه ۳۰ روزه و حریم خصوصی.')
@section('canonical', 'https://talalive.ir/terms')

@section('content')
<div class="py-12 sm:py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto space-y-8">
    <h1 class="text-2xl sm:text-3xl font-black text-stone-900 dark:text-white">قوانین و شرایط استفاده از خدمات طلالایو</h1>
    <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-3xl p-6 sm:p-10 shadow-sm">
        @include('partials.terms-content', ['compact' => false])
    </div>
</div>
@endsection
