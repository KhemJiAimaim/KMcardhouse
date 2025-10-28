@extends('layouts.main')

@section('title')
    All Crad
@endsection

@section('style')
    <script src="https://cdn.jsdelivr.net/jsbarcode/3.11.0/JsBarcode.all.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @vite('resources/css/home/swiper.css')
    {{-- @vite('resources/css/home/preview_img.css') --}}
@endsection

@section('contents')
    <div class="max-w-[1536px] w-full h-full mx-auto flex flex-row justify-between pt-12 pb-6 px-4 2xl:gap-8 gap-4">
        <div class="2xl:max-w-[20%] w-fit h-full flex flex-col lg:gap-y-4 gap-2 max-md:hidden">
            <div
                class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4">
                <p class="text-black 2xl:text-2xl text-xl">ประเภทการ์ด</p>
                <ul class="flex flex-col justify-center items-start gap-2 list-out lg:ml-8 ml-4">
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer" data-id="1">การ์ดงานแต่ง</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer" data-id="2">การ์ดงานบุญ</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer" data-id="3">การ์ดงานศพ</li>
                </ul>
            </div>

            <div
                class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4">
                <p class="text-black 2xl:text-2xl text-xl">สไตล์การ์ด</p>
                <ul class="flex flex-col justify-center items-start gap-2 list-out lg:ml-8 ml-4">
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">มินิมอล</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">สวน และ ดอกไม้</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">Boarding Pass</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ใส่รูปภาพ</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ภาพวาด</li>
                </ul>
                <div class="border-t border-[#e7e7e7] border-dashed flex justify-center items-center w-full pt-1">
                    <p class="text-[#C0C0C0] text-base font-light">ทั้งหมด</p>
                </div>
            </div>

            <div
                class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4">
                <p class="text-black 2xl:text-2xl text-xl">ของชำร่วย</p>

                <ul class="flex flex-col justify-center items-start gap-2 list-out lg:ml-8 ml-4">
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ของรับไหว้</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">เทียนหอม</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ช้อน ส้อม</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">เข็มกลัด</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">กระเป๋าผ้าพิมพ์ลาย (เล็ก)</li>
                    <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">แก้วเซรามิก</li>
                </ul>
                <div class="border-t border-[#e7e7e7] border-dashed flex justify-center items-center w-full pt-1">
                    <p class="text-[#C0C0C0] text-base font-light">ทั้งหมด</p>
                </div>
            </div>

            <div
                class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4">
                <p class="text-black 2xl:text-2xl text-xl">ธีมสี</p>
                <div class="grid 2xl:grid-cols-6 grid-cols-4 items-start gap-2 lg:mx-2">
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#C0C0C0]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#00AA88]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#FF7782]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#0F52BA]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#78A3D4]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#EDE8D0]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#E95C00]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#800020]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#D4941E]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#BB61AD]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#000000]">
                    </div>
                    <div
                        class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#FFFFFF]">
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4"
                x-data="rangeSlider" x-init="init($refs, 0, 500, 10, 350)">
                <p class="text-black text-2xl">ราคา</p>

                <div class="flex flex-col gap-1 w-full">
                    <div class="flex items-center justify-center w-full">
                        <input type="hidden" name="from" x-model="from" />
                        <input type="hidden" name="to" x-model="to" />

                        <div class="relative w-full max-w-[400px] h-1 bg-gray-300 rounded-full" x-ref="slider">
                            <div class="absolute bg-red-400 h-full" :style="`left: ${getMinPos()}; width: ${getWidth()}`">
                            </div>
                            <div class="absolute -ml-2 -top-2 w-5 h-5 bg-red-600 rounded-full shadow cursor-pointer z-30"
                                :style="`left: ${getFromPos()}`" @mousedown="dragFrom = true" @touchstart="dragFrom = true">
                            </div>
                            <div class="absolute -ml-2 -top-2 w-5 h-5 bg-red-600 rounded-full shadow cursor-pointer z-30"
                                :style="`left: ${getToPos()}`" @mousedown="dragTo = true" @touchstart="dragTo = true">
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 flex justify-between text-sm font-medium select-none text-gray-700">
                        <span x-text="Math.min(from, to)"></span>
                        <span x-text="Math.max(from, to)"></span>
                    </div>

                </div>
            </div>

            <a href="/"
                class="bg-[#EE0043] px-4 py-2 w-full sm:text-2xl text-xl rounded-lg shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                สั่งพิมพ์</a>

        </div>

        <div class="flex justify-between flex-col gap-6 w-full">
            <div class="w-full flex flex-col gap-y-4">
                <div
                    class="flex md:flex-row flex-col justify-between md:items-end items-center border-b border-[#EE0043] pb-4 gap-2">
                    <p class="text-2xl">การ์ดแต่งงาน</p>
                    <div class="flex justify-center items-center">
                        <label for="search-data" class="text-sm font-medium text-gray-900 sr-only">ค้นหา...</label>

                        <div class="relative w-56 shadow-md rounded-full">
                            <!-- Input -->
                            <input type="search" id="search-data"
                                class="block w-full p-2 px-4 pr-10 text-[16px] text-gray-900 bg-white border border-[#e7e7e7] rounded-full outline-none placeholder:text-[14px]"
                                placeholder="ค้นหา..." required>

                            <!-- Icon -->
                            <img src="/img/icon/search.png" alt="search"
                                class="w-5 h-5 absolute top-1/2 right-3 -translate-y-1/2 pointer-events-none drop-shadow-sm">
                        </div>

                    </div>

                </div>

                <div class="w-full flex justify-between gap-3 items-center">
                    <div class="flex gap-2 items-center md:hidden cursor-pointer" id="mobile-menu">
                        <div class="w-[20px] h-[20px]">
                            <img src="/img/icon/menu-alt.png" alt="" class="w-full h-full cursor-pointer">
                        </div>
                        <p class="text-base">เมนู</p>
                    </div>

                    <div class="w-full flex justify-end items-center relative gap-2">
                        <div class="w-[20px] h-[20px]">
                            <img src="/img/icon/filter-list.png" alt="" class="w-full h-full cursor-pointer">
                        </div>
                        <div
                            class="absolute rounded-lg border border-[#e7e7e7] right-0 top-full min-w-[200px] w-fit p-2 z-50 bg-white flex flex-col gap-1 justify-center mt-2 hidden">
                            <p class="hover:bg-[#EE0043] hover:text-white p-2 rounded-md cursor-pointer">สินค้าล่าสุด</p>
                            <p class="hover:bg-[#EE0043] hover:text-white p-2 rounded-md cursor-pointer">ยอดนิยม</p>
                            <p class="hover:bg-[#EE0043] hover:text-white p-2 rounded-md cursor-pointer">สินค้าขายดี</p>
                            <p class="hover:bg-[#EE0043] hover:text-white p-2 rounded-md cursor-pointer">ราคาต่ำ ไป สูง</p>
                            <p class="hover:bg-[#EE0043] hover:text-white p-2 rounded-md cursor-pointer">ราคาสูง ไป ต่ำ</p>
                        </div>
                    </div>
                </div>

                <div class="grid xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 grid-cols-2 w-full h-full gap-6">
                    @for ($i = 0; $i < 15; $i++)
                        <div class="w-full xl:max-h-[350px] md:max-h-[200px] h-full flex flex-col justify-between gap-2 cursor-pointer group"
                            id="detail"> {{-- data-id="{{ $product->id }} --}}
                            <div class="w-full  max-h-[85%] h-full">
                                <img src="/img/pic/card.png" alt=""
                                    class="w-full h-full object-cover rounded-2xl shadow-md group-hover:scale-95 transition duration-200 ease-in-out">
                            </div>

                            <div class="flex flex-col justify-center items-start">
                                <p class="md:text-sm text-[12px] font-light text-[#78A3D4]">weding Card / minimal</p>
                                <p class="2xl:text-xl text-sm font-light text-black">การ์ดแต่งงาน MN-{{ $i }}
                                </p>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>


            {{-- pagination --}}
            <div class="flex gap-2 bg-white rounded-full py-1 px-2 lg:justify-end justify-center items-center w-fit  lg:ml-auto mx-auto shadow-sm">
                <div class="w-[35px] h-[35px] rotate-180">
                    <img src="/img/icon/next.png" alt=""
                        class="w-full h-full invert-1 brightness-1 opacity-35 cursor-pointer hover:scale-95 transition duration-200 ease-in-out">
                </div>
                @for ($i = 1; $i < 4; $i++)
                    <div
                        class="{{ $i === 1 ? 'bg-[#EE0043]' : 'bg-[#D9D9D9]' }} p-1 rounded-full lg:w-[40px] w-[30px] lg:h-[40px] h-[30px] flex items-center justify-center hover:bg-[#EE0043] cursor-pointer shadow-md transition duration-200 ease-in-out">
                        <p class="text-center text-white text-2xl font-medium">{{ $i }}</p>
                    </div>
                @endfor
                {{-- <div class="bg-[#D9D9D9] p-1 rounded-full w-[40px] h-[40px] items-center flex justify-center hover:bg-[#EE0043] cursor-pointer shadow-md transition duration-200 ease-in-out">
                        <p class="text-center text-white text-2xl font-medium">...</p>
                    </div> --}}
                <div class="w-[35px] h-[35px]">
                    <img src="/img/icon/next.png" alt=""
                        class="w-full h-full cursor-pointer hover:scale-95 transition duration-200 ease-in-out">
                </div>

            </div>
        </div>
    </div>

    <div id="m-fillter" class="inset-0 shadow-md overflow-hidden z-[1000] flex justify-end fixed bg-black/60 backdrop-blur-sm hidden">
        <div class="w-fit h-fit flex flex-col justify-center  gap-3 p-4 py-4 bg-white rounded-2xl m-auto mx-4">
            <div class="flex justify-end col-span-2 h-fit">
                <div class="w-8 h-8 cursor-pointer hover:scale-110 transition-opacity duration-200" id="close-fillter">
                    <img src="/img/icon/close.png" alt="Close Icon" class="w-full h-full">
                </div>
            </div>
            <div class="2xl:max-w-[20%] w-fit h-full grid grid-cols-2 lg:gap-y-4 gap-3 ">

                {{-- box1 --}}
                <div class="flex flex-col gap-3">
                    <div
                        class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4 h-fit">
                        <p class="text-black 2xl:text-2xl text-xl">ประเภทการ์ด</p>
                        <ul class="flex flex-col justify-center items-start gap-2 list-out lg:ml-8 ml-4">
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer" data-id="1">
                                การ์ดงานแต่ง
                            </li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer" data-id="2">
                                การ์ดงานบุญ
                            </li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer" data-id="3">
                                การ์ดงานศพ
                            </li>
                        </ul>
                    </div>

                    <div
                        class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4 h-fit">
                        <p class="text-black 2xl:text-2xl text-xl">สไตล์การ์ด</p>
                        <ul class="flex flex-col justify-center items-start gap-2 list-out lg:ml-8 ml-4">
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">มินิมอล</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">สวน และ ดอกไม้</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">Boarding Pass</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ใส่รูปภาพ</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ภาพวาด</li>
                        </ul>
                        <div class="border-t border-[#e7e7e7] border-dashed flex justify-center items-center w-full pt-1">
                            <p class="text-[#C0C0C0] text-base font-light">ทั้งหมด</p>
                        </div>

                    </div>

                    <div class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4 h-fit"
                        x-data="rangeSlider" x-init="init($refs, 0, 500, 10, 350)">
                        <p class="text-black text-2xl">ราคา</p>

                        <div class="flex flex-col gap-1 w-full">
                            <div class="flex items-center justify-center w-full">
                                <input type="hidden" name="from" x-model="from" />
                                <input type="hidden" name="to" x-model="to" />

                                <div class="relative w-full max-w-[400px] h-1 bg-gray-300 rounded-full" x-ref="slider">
                                    <div class="absolute bg-red-400 h-full"
                                        :style="`left: ${getMinPos()}; width: ${getWidth()}`">
                                    </div>
                                    <div class="absolute -ml-2 -top-2 w-5 h-5 bg-red-600 rounded-full shadow cursor-pointer z-30"
                                        :style="`left: ${getFromPos()}`" @mousedown="dragFrom = true"
                                        @touchstart="dragFrom = true">
                                    </div>
                                    <div class="absolute -ml-2 -top-2 w-5 h-5 bg-red-600 rounded-full shadow cursor-pointer z-30"
                                        :style="`left: ${getToPos()}`" @mousedown="dragTo = true"
                                        @touchstart="dragTo = true">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-2 flex justify-between text-sm font-medium select-none text-gray-700">
                                <span x-text="Math.min(from, to)"></span>
                                <span x-text="Math.max(from, to)"></span>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- box1 --}}
                <div class="flex flex-col gap-3">
                    <div
                        class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4 h-fit">
                        <p class="text-black 2xl:text-2xl text-xl">ของชำร่วย</p>

                        <ul class="flex flex-col justify-center items-start gap-2 list-out lg:ml-8 ml-4">
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ของรับไหว้</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">เทียนหอม</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">ช้อน ส้อม</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">เข็มกลัด</li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">กระเป๋าผ้าพิมพ์ลาย (เล็ก)
                            </li>
                            <li class="2xl:text-lg text-base font-light list-disc cursor-pointer">แก้วเซรามิก</li>
                        </ul>
                        <div class="border-t border-[#e7e7e7] border-dashed flex justify-center items-center w-full pt-1">
                            <p class="text-[#C0C0C0] text-base font-light">ทั้งหมด</p>
                        </div>
                    </div>

                    <div
                        class="bg-white shadow-md p-4 rounded-lg border border-[#e7e7e7] flex flex-col justify-center items-start gap-4 h-fit">
                        <p class="text-black 2xl:text-2xl text-xl">ธีมสี</p>
                        <div class="grid 2xl:grid-cols-6 grid-cols-5 items-start gap-2 lg:mx-2">
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#C0C0C0]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#00AA88]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#FF7782]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#0F52BA]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#78A3D4]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#EDE8D0]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#E95C00]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#800020]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#D4941E]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#BB61AD]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#000000]">
                            </div>
                            <div
                                class="min-w-6 min-h-6 w-full h-full rounded-sm shadow-sm hover:scale-85 transition ease-in-out duration-200 cursor-pointer bg-[#FFFFFF]">
                            </div>
                        </div>
                    </div>

                    <a href="/"
                        class="bg-[#EE0043] px-4 py-4 h-fit sm:text-2xl text-xl rounded-lg shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                        สั่งพิมพ์</a>
                </div>
            </div>
        </div>
    </div>

    <div id="detailProduct" class="modal fixed top-0 left-0 w-full h-full bg-black/40 flex items-center justify-center z-[99] hidden">
        <div
            class="modal-content bg-white 2xl:w-[45%] xl:w-[60%] sm:w-[80%] w-[95%] mx-4 p-4  rounded-lg flex flex-col justify-center">
            <div class="flex justify-end w-full">
                <div id="close-modal" class="w-[35px] h-[35px]">
                    <img src="/img/icon/close.png" alt=""
                        class="w-full h-full cursor-pointer hover:scale-95 transition duration-200 ease-in-out">
                </div>
            </div>

            <div class="flex sm:flex-row flex-col sm:gap-4 gap-2 justify-between items-start">
                <div class="swiper mySwiper rounded-3xl w-full">
                    <div class="swiper-wrapper sm:mx-auto mb-8 rounded-3xl">
                        <div class="swiper-slide rounded-xl m-auto">
                            <img src="/img/pic/card.png" alt=""
                                class="sm:max-w-[300px] max-w-[200px] w-full sm:max-h-[440px] max-h-[340px] h-fit rounded-xl drop-shadow-sm">
                        </div>
                        <div class="swiper-slide rounded-xl m-auto">
                            <img src="/img/pic/download (2) 1.png" alt=""
                                class="sm:max-w-[300px] max-w-[200px] w-full sm:max-h-[440px] max-h-[340px] h-fit rounded-xl drop-shadow-sm">
                        </div>
                        <div class="swiper-slide rounded-xl m-auto">
                            <img src="/img/pic/download (2) 2.png" alt=""
                                class="sm:max-w-[300px] max-w-[200px] w-full sm:max-h-[440px] max-h-[340px]h-fit rounded-xl drop-shadow-sm">
                        </div>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

                <div class="w-full flex flex-col sm:gap-4 gap-2 md:mx-4 ">
                    <div class="flex flex-col w-full">
                        <p class="2xl:text-2xl text-xl font-blod text-black">การ์ดแต่งงาน MN-01</p>
                        <p class="text-sm font-light text-[#78A3D4]">weding Card / minimal</p>
                    </div>

                    <div class="flex flex-col gap-2 justify-start items-center w-full overflow-hidden">
                        <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                            <p class="w-[100px]">ขนาด</p>
                            <p>5X7 นิ้ว</p>
                        </div>
                        <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2 ">
                            <p class="w-[100px]">ชนิดกระดาษ</p>
                            <p>กระดาษการ์ด</p>
                        </div>
                        <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                            <p class="w-[100px]">การพิมพ์</p>
                            <p>หนึ่งหน้า</p>
                        </div>
                        <div class="flex border-b border-dashed border-[#D9D9D9] w-full py-2">
                            <p class="w-[100px]">ราคา</p>
                            <p>6 - 10 บาท</p>
                        </div>
                    </div>


                    <div class="flex flex-col gap-2 w-full">
                        <p class="">รายละเอียด</p>
                        <p
                            class="sm:max-h-[150px] max-h-[100px] h-full break-words whitespace-normal overflow-y-auto text-base font-light">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam asperiores, sapiente excepturi ab
                            omnis
                            fugit reiciendis sint quaerat magnam suscipit vero quisquam nemo sit accusantium pariatur?
                            Pariatur,
                            nostrum aut earum saepe mollitia nisi deserunt tempore, consequatur enim dolorum fugiat debitis
                            esse
                            possimus fuga id iste amet commodi ipsum perspiciatis assumenda qui odio minus blanditiis
                            distinctio?
                            Aspernatur accusantium molestias voluptas possimus quam saepe. Magnam quos odit dolorum eos
                            tempora,
                            iusto expedita asperiores ad explicabo mollitia, quam numquam? Voluptatem quasi cum ea quisquam
                            hic error
                            nam iusto accusantium commodi eius harum ab impedit veniam nisi eveniet, nemo at inventore,
                            illum,
                            numquam totam.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection


@section('script')
    @vite('resources/js/allCard/modal.js')
    @vite('resources/js/allCard/swiper.js')
    @vite('resources/js/allCard/slider.js')
    @vite('resources/js/allCard/fillterM.js')
@endsection
