@extends('layouts.main')

@section('title')
    Crad Online
@endsection

@section('style')
    {{-- @vite('resources/css/home/preview_img.css') --}}
@endsection

@section('contents')
    <div class="pt-12 pb-6 px-4">
        <div
            class="flex flex-col bg-white lg:p-6 p-4 rounded-xl shadow 2xl:max-w-[1536px] lg:max-w-[90%] w-full mx-auto gap-6">
            <p class="xl:text-3xl text-2xl font-medium text-left">การ์ดแต่งงานออนไลน์</p>
            <div class="md:max-w-[50%] w-full h-full mx-auto">
                <img src="/img/pic/mobile (1).png" alt="" class="w-full h-full drop-shadow-lg">
            </div>

            <div class="w-full flex justify-center">
                <button id="video-open"
                    class="bg-[#EE0043] py-2 px-4 rounded-lg w-[150px] 2xl:text-xl text-base text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out cursor-pointer">ดูตัวอย่าง</button>
            </div>

            <div class="flex flex-col gap-4">
               
                <p class="text-left lg:text-xl text-lg">การ์ดออนไลน์มีอะไรบ้าง</p>
                <ul class="flex flex-col justify-center items-start gap-2 list-out w-[95%] ml-auto">
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s</li>
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s</li>
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Popup แสดงวิดีโอ -->
    <div id="video-modal"
        class="fixed inset-0 bg-black/40 flex justify-center items-center hidden z-[100] w-full">
        <div
            class="relative bg-transparent xl:w-[950px] sm:w-[700px] ss:w-[500px] w-[380px] h-[650px] max-xl:h-[500px] max-md:h-[350px] p-4">
            <!-- วิดีโอ -->

            <iframe id="video-frame" class="w-full h-full" frameborder="0" allow="autoplay; encrypted-media"
                allowfullscreen></iframe>
            <!-- ปุ่มปิด -->
            <div class="flex justify-center items-center cursor-pointer group mt-2 " id="video-close">

                 <div id="close-modal" class="w-[50px] h-[50px] bg-white p-0.5 rounded-full">
                    <img src="/img/icon/close.png" alt=""
                        class="w-full h-full cursor-pointer hover:scale-85 transition duration-200 ease-in-out">
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')
    {{-- @vite('resources/js/allCard/modal.js') --}}
    @vite('resources/js/video/video.js')
@endsection
