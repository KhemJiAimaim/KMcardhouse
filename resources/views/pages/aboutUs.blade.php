@extends('layouts.main')

@section('title')
    How to order
@endsection

@section('style')
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endsection

@section('contents')
    <div class="pt-12 pb-6 px-4 flex flex-col">
        <div
            class="flex flex-col bg-white lg:p-6 p-4 rounded-t-xl shadow max-w-[1536px] w-full mx-auto md:gap-8 gap-4">
            <p class="xl:text-3xl text-2xl font-medium text-left">เกี่ยวกับเรา</p>

            <div class="flex md:flex-row flex-col justify-between items-center lg:gap-4 md:gap-16 gap-8 ">
                <div class="flex flex-col sm:gap-16 gap-8 w-full items-center">
                    <p class="text-lg text-center">หากท่านต้องการติดต่อ หรือสอบถามเรื่องงานการ์ดต่าง ๆ 
                        สามารถกรอกข้อมูลเพือให้ทางเจ้าหน้าที่ติดต่อกลับ</p>
                    <div class="grid lg:grid-cols-1 grid-cols-1 gap-6 justify-start lg:mx-8">
                        <a href="/" class="flex justify-start gap-4 items-center">
                            <div class="md:w-[50px] md:h-[50px] w-[30px] h-[30px]">
                                <img src="/img/icon/facebook.png" alt="" class="w-full h-full">
                            </div>
                            <p class="md:text-xl text-lg">K&M Cardhose</p>
                        </a>
                        <a href="/" class="flex justify-start gap-4 items-center">
                            <div class="md:w-[50px] md:h-[50px] w-[30px] h-[30px]">
                                <img src="/img/icon/line.png" alt="" class="w-full h-full">
                            </div>
                            <p class="md:text-xl text-lg">@kmcardhouse</p>
                        </a>
                        <a href="/" class="flex justify-start gap-4 items-center">
                            <div class="md:w-[50px] md:h-[50px] w-[30px] h-[30px]">
                                <img src="/img/icon/phone.png" alt="" class="w-full h-full">
                            </div>
                            <p class="md:text-xl text-lg">098-XXX-XXXX</p>
                        </a>
                        <a href="/" class="flex justify-start gap-4 items-center">
                            <div class="md:w-[50px] md:h-[50px] w-[30px] h-[30px]">
                                <img src="/img/icon/map.png" alt="" class="w-full h-full">
                            </div>
                            <p class="md:text-xl text-lg">63 ม.23 ต.หัวขวาง อ.โกสุมพิสับ</p>
                        </a>
                    </div>
                </div>

                <div class="max-w-[500px] w-full mx-auto "><img src="/img/pic/8967980_4044400.jpg" alt="" class="">
                </div>
            </div>
        </div>

        <div class="2xl:max-w-[1536px] lg:max-w-[90%] w-full md:h-[350px] h-[200px] mx-auto shadow rounded-b-xl">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d239.40371745487104!2d103.05550796422183!3d16.248204678036583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2s!5e0!3m2!1sth!2sth!4v1754731735876!5m2!1sth!2sth"
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" class="rounded-b-xl"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
@endsection


@section('script')
    {{-- @vite('resources/js/allCard/modal.js') --}}
@endsection