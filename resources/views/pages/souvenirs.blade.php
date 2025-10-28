@extends('layouts.main')

@section('title')
    Souvenirs
@endsection

@section('style')
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @vite('resources/css/home/swiper.css')
@endsection

@section('contents')
    <div class="pt-12 pb-6 px-4">
        <div
            class="flex flex-col bg-white lg:p-6 p-4 rounded-xl shadow 2xl:max-w-[1536px] lg:max-w-[90%] w-full mx-auto md:gap-8">
            <p class="xl:text-3xl text-2xl font-medium text-left">ของชำร่วย</p>

            <div class="flex flex-col sm:gap-8 gap-4">
                <div class="grid md:grid-cols-2 grid-cols-1 gap-4 ">
                    <div class="swiper mySwiper rounded-3xl w-full px-4">
                        <div class="swiper-wrapper sm:mx-auto mb-20 rounded-3xl ">
                            <div class="swiper-slide rounded-xl m-auto">
                                <img src="/img/pic/wedding1.jpg" alt=""
                                    class="sm:max-w-[350px] max-w-[300px] w-full sm:max-h-[280px] max-h-[240px] h-fit rounded-xl drop-shadow-sm object-cover">
                            </div>
                            <div class="swiper-slide rounded-xl m-auto">
                                <img src="/img/pic/wedding1.jpg" alt=""
                                    class="sm:max-w-[350px] max-w-[300px] w-full sm:max-h-[280px] max-h-[240px] h-fit rounded-xl drop-shadow-sm object-cover">
                            </div>
                           

                        </div>
                        <div class="swiper-pagination swiper-pagination"></div>
                    </div>

                    <div class=" flex flex-col sm:gap-4 gap-2 p-4 bg-white rounded-lg">
                        <div class="flex flex-col">
                            <p class="2xl:text-2xl text-xl font-blod text-black">แก้วน้ำเซรามิก</p>
                        </div>

                        <div class="flex flex-col gap-2 justify-start items-center ">
                            <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                                <p class="w-[100px]">ขนาด</p>
                                <p class="">5X7 นิ้ว</p>
                            </div>

                            <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                                <p class="w-[100px]">การพิมพ์</p>
                                <p class="">หนึ่งหน้า</p>
                            </div>
                            <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                                <p class="w-[100px]">ราคา</p>
                                <p class="">6 - 10 บาท</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <p class="">รายละเอียด</p>
                            <p class="sm:max-h-[150px] max-h-[80px] h-full break-all overflow-auto txet-base font-light">
                                Lorem
                                ipsum dolor sit amet consectetur adipisicing elit. Ipsam asperiores, sapiente excepturi
                                ab omnis
                                fugit reiciendis sint quaerat magnam suscipit vero quisquam nemo sit accusantium
                                pariatur?
                            </p>
                        </div>

                    </div>
                </div>

                <div class="grid md:grid-cols-2 grid-cols-1 gap-4">
                    <div class=" flex flex-col sm:gap-4 gap-2 p-4 bg-white rounded-lg md:order-1 order-2">
                        <div class="flex flex-col">
                            <p class="2xl:text-2xl text-xl font-blod text-black">กระเป๋าผ้าพิมพ์ลาย (เล็ก)</p>
                        </div>

                        <div class="flex flex-col gap-2 justify-start items-center ">
                            <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                                <p class="w-[100px]">ขนาด</p>
                                <p class="">5X7 นิ้ว</p>
                            </div>

                            <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                                <p class="w-[100px]">การพิมพ์</p>
                                <p class="">หนึ่งหน้า</p>
                            </div>
                            <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                                <p class="w-[100px]">ราคา</p>
                                <p class="">6 - 10 บาท</p>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <p class="">รายละเอียด</p>
                            <p class="sm:max-h-[150px] max-h-[80px] h-full break-all overflow-auto txet-base font-light">
                                Lorem
                                ipsum dolor sit amet consectetur adipisicing elit. Ipsam asperiores, sapiente excepturi
                                ab omnis
                                fugit reiciendis sint quaerat magnam suscipit vero quisquam nemo sit accusantium
                                pariatur?
                            </p>
                        </div>

                    </div>
                    <div class="swiper mySwiper2 rounded-3xl w-full px-4 md:order-2 order-1">
                        <div class="swiper-wrapper sm:mx-auto mb-20 rounded-3xl ">
                            <div class="swiper-slide rounded-xl m-auto">
                                <img src="/img/pic/wedding3.jpg" alt=""
                                    class="sm:max-w-[350px] max-w-[300px] w-full sm:max-h-[280px] max-h-[240px] h-fit rounded-xl drop-shadow-sm object-cover">
                            </div>
                            <div class="swiper-slide rounded-xl m-auto">
                                <img src="/img/pic/wedding3.jpg" alt=""
                                    class="sm:max-w-[350px] max-w-[300px] w-full sm:max-h-[280px] max-h-[240px] h-fit rounded-xl drop-shadow-sm object-cover">
                            </div>
                            <div class="swiper-slide rounded-xl m-auto">
                                <img src="/img/pic/wedding3.jpg" alt=""
                                    class="sm:max-w-[350px] max-w-[300px] w-full sm:max-h-[280px] max-h-[240px] h-fit rounded-xl drop-shadow-sm object-cover">
                            </div>

                        </div>
                        <div class="swiper-pagination swiper-pagination2"></div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection


@section('script')
    {{-- @vite('resources/js/allCard/modal.js') --}}
    @vite('resources/js/souvenirs/swiper.js')
@endsection
