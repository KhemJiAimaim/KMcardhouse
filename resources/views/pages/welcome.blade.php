@extends('layouts.main')

@section('title')
    home
@endsection

@section('style')
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    @vite('resources/css/home/swiper.css')
    {{-- @vite('resources/css/home/preview_img.css') --}}
@endsection

@section('contents')
    {{-- <div style="position: relative; display: inline-block; width:600px; height:800px; cursor:pointer;"
        onclick="window.open('https://www.tiktok.com/@p224_.09/live', '_blank')">

        <video src="/video/Download.mp4" width="600" height="800" autoplay muted loop playsinline style="cursor: pointer;"
            onclick="window.open('https://www.tiktok.com/@p224_.09/live', '_blank')">
        </video>


        <!-- layer โปร่งใสครอบ -->
        <div style="position:absolute; top:0; left:0; width:100%; height:100%;"></div>
    </div> --}}

    <div class="pt-12 pb-6">
        <section class="2xl:max-w-[1536px] max-w-[95%]  w-full mx-auto pb-12 px-4">
            <div class="flex md:flex-row flex-col justify-between gap-6 items-center">
                <div class="w-full ">
                    <div class="md:max-w-[300px] max-w-[300px] w-full h-auto mx-auto flex lg:justify-start"><img
                            src="/img/logo/logo.png" alt="" class="w-full h-full"></div>
                </div>
                <div class="flex lg:justify-end w-full mx-auto">
                    <p class="lg:text-2xl text-lg md:text-left text-center xl:w-[60%] ">รับผลิตการ์ดเชิญครบวงจร
                        มีหลากหลายรูปแบบให้เลือก บริการประทับใจ ราคาถูก</p>
                </div>
            </div>
        </section>

        <section class="relative z-40 max-w-[1536px] w-full mx-auto md:p-8 p-4 px-4">
            <!-- พื้นหลัง -->
            <div class="absolute inset-0 z-0 ">
                <img src="/img/bg/1075073_OMYCNB0.jpg" alt="background"
                    class="w-full h-full object-cover rounded-xl drop-shadow-md">
            </div>

            <!-- เนื้อหาด้านบน -->
            <div
                class="relative bg-white lg:p-4 p-2 z-10 rounded-xl shadow-lg flex flex-col justify-center items-center drop-shadow-md ">

                <div class="swiper mySwiper">
                    <div class="swiper-wrapper rounded-lg mx-auto mb-12">
                        <div class="swiper-slide rounded-lg m-auto">
                            <img src="/img/pic/c-1.png" alt=""
                                class="max-w-[400px] w-full max-h-[520px] h-fit rounded-lg shadow-sm" />
                        </div>

                        <div class="swiper-slide rounded-lg m-auto">
                            <img src="/img/pic/c-3.png" alt=""
                                class="max-w-[400px] w-full max-h-[520px] h-fit rounded-lg shadow-sm" />
                        </div>

                        <div class="swiper-slide rounded-lg m-auto">
                            <img src="/img/pic/c-3.png" alt=""
                                class="max-w-[400px] w-full max-h-[520px] h-fit rounded-lg shadow-sm" />
                        </div>

                        <div class="swiper-slide rounded-lg m-auto">
                            <img src="/img/pic/c-2.png" alt=""
                                class="max-w-[400px] w-full max-h-[520px] h-fit rounded-lg shadow-sm" />
                        </div>

                        <div class="swiper-slide rounded-lg m-auto">
                            <img src="/img/pic/c-1.png" alt=""
                                class="max-w-[400px] w-full max-h-[520px] h-fit rounded-lg shadow-sm" />
                        </div>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

                <div class="flex flex-col justify-center items-center gap-2">
                    <p class="sm:text-[3rem] text-[2rem] font-semibold niramit-regular">การ์ดงานบุญ</p>
                    <p class="md:text-lg font-light md:w-[70%] text-center ">Lorem Ipsum is simply dummy text of the
                        printing
                        and
                        typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s,
                        when
                        an unknown printer took a galley of type and scrambled it to make a type specimen book. It has
                        survived
                        not only five centuries, but also the leap into electronic typesetting, remaining essentially
                        unchanged.
                    </p>
                </div>

                <div class="flex justify-center items-center mt-8">
                    <a href="/"
                        class="bg-[#EE0043] px-2 py-1 w-[150px] sm:text-lg rounded-md shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                        ดูเพิ่มเติม</a>
                </div>
            </div>

            <div class="absolute rotate-12 -top-28 -left-30 z-50 md:block hidden drop-shadow-md">
                <img src="/img/pic/d1 1.png" alt="" class="">
            </div>
            <div class="absolute -bottom-34 -right-30 z-30 xl:block hidden drop-shadow-md ">
                <img src="/img/pic/d1 2.png" alt="" class="">
            </div>
        </section>

        <section class="relative lg:mt-16 sm:mt-8 mt-4 items-center">
            <div
                class="flex md:flex-row flex-col justify-between max-w-[1536px] w-full mx-auto z-10 relative lg:p-4 p-2 md:gap-6 gap-2 pt-12 px-4">
                <!-- รูปภาพสองรูปในฝั่งซ้าย -->
                <div class="swiper mySwiper2 rounded-3xl md:order-1 order-2">
                    <div class="swiper-wrapper mx-auto mb-8 rounded-3xl">
                        <div class="swiper-slide rounded-3xl m-auto">
                            <img src="/img/pic/card.png" alt=""
                                class="max-w-[500px] w-full max-h-[740px] h-fit rounded-3xl drop-shadow-sm">
                        </div>
                        <div class="swiper-slide rounded-3xl m-auto">
                            <img src="/img/pic/download (2) 1.png" alt=""
                                class=" max-w-[500px] w-full max-h-[740px] h-fit rounded-3xl drop-shadow-sm">
                        </div>
                        <div class="swiper-slide rounded-3xl m-auto">
                            <img src="/img/pic/download (2) 2.png" alt=""
                                class=" max-w-[500px] w-full max-h-[740px] h-fit rounded-3xl drop-shadow-sm">
                        </div>

                    </div>
                    <div class="swiper-pagination swiper-pagination2"></div>
                </div>

                <div class="flex flex-col justify-between w-full gap-6 md:order-2 order-1">
                    <div class="flex flex-col md:gap-16 gap-12">
                        <p
                            class="lavishly-yours-regular text-[80px] lg:text-[120px] 2xl:text-[160px] leading-none text-center mx-auto font-semibold">
                            Wedding
                            card</p>
                        <p class=" font-light text-base"> Lorem Ipsum is simply dummy text of the printing and typesetting
                            industry. Lorem
                            Ipsum
                            has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a
                            galley
                            of type and scrambled it to make a type specimen book. It has survived not only five centuries,
                            but
                            also
                            the leap into electronic typesetting, remaining essentially unchanged.</p>
                    </div>

                    <div class="flex md:justify-end justify-center items-center ">
                        <a href="/"
                            class="bg-[#EE0043] px-2 py-1 w-[150px] sm:text-lg rounded-md shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                            ดูเพิ่มเติม</a>
                    </div>
                </div>
            </div>

            <div class="absolute top-0 right-0 drop-shadow-md lg:opacity-100 opacity-60">
                <img src="/img/pic/Vector (2).png" alt="" class="w-full h-full">
            </div>
            <div class="absolute bottom-0 left-0 drop-shadow-md lg:opacity-100 opacity-60">
                <img src="/img/pic/Vector (1).png" alt="" class="">
            </div>
        </section>

        <section class="relative lg:mt-16 sm:mt-8 mt-2 items-center bg-[#333333] lg:p-8 p-4">
            <div class=" border-3 border-[#D4941E] mx-auto rounded-4xl lg:p-4 p-2">
                <div class="max-w-[1536px] w-full flex flex-col mx-auto gap-6 py-2">
                    <div class="flex flex-col gap-4 sm:justify-start justify-center 2xl:ml-[3rem] sm:ml-[11rem]">
                        <p
                            class="niramit-regular text-white sm:text-[3rem] text-[2rem] w-full font-semibold lg:text-left sm:text-right text-center">
                            การ์ดงานศพ</p>
                        <p class="text-white sm:text-justify font-light indent-12">Lorem ipsum dolor sit amet consectetur
                            adipisicing elit. Est, dolores. Eveniet officiis facilis nisi alias aut voluptates, cum quis
                            labore
                            id necessitatibus facere similique quasi tempore asperiores! Similique omnis labore, consectetur
                            reiciendis aut fugit ex eos architecto reprehenderit at sint.</p>
                    </div>


                    <div class="grid grid-cols-2 lg:grid-cols-4 sm:gap-4 gap-2 ">
                        <div class="flex flex-col sm:gap-4 gap-2 w-full h-full">
                            <img src="/img/pic/d-1.png" alt="" class="h-full shadow-md">
                            <img src="/img/pic/d-2.png" alt="" class="h-full shadow-md">
                        </div>
                        <div class="flex flex-col sm:gap-4 gap-2 w-full h-full">
                            <img src="/img/pic/d-1.png" alt="" class="h-full shadow-md">
                            <img src="/img/pic/d-2.png" alt="" class="h-full shadow-md">
                        </div>
                        <div class="w-full max-h-[700px] h-full">
                            <img src="/img/pic/d-3.jpg" alt="" class="h-full shadow-md">
                        </div>
                        <div class="w-full max-h-[700px] h-full">
                            <img src="/img/pic/d-3.jpg" alt="" class="h-full shadow-md">
                        </div>
                    </div>

                    <div class="flex sm:justify-end justify-center items-center">
                        <a href="/"
                            class="bg-[#EE0043] px-2 py-1 w-[150px] sm:text-lg rounded-md shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                            ดูเพิ่มเติม</a>
                    </div>

                </div>

            </div>

            <div class="absolute -top-32 left-0 md:block hidden drop-shadow-md">
                <img src="/img/pic/floral-card 1.png" alt="" class="w-full h-full">
            </div>
        </section>

        <section class="relative z-40 mx-auto md:p-8 p-4 px-4">
            <!-- พื้นหลัง -->
            <div class="absolute inset-0 z-0 ">
                <img src="/img/bg/15273853_5570027 1.png" alt="background" class="w-full h-full object-cover">
            </div>
            <div
                class="flex flex-col justify-between max-w-[1536px] w-full mx-auto z-10 relative lg:p-4 p-2 md:gap-8 gap-4 ">
                <div class="flex flex-col justify-center items-center w-full gap-4">
                    <p class="text-[#333333] sm:text-[3rem] text-[2rem] drop-shadow-xl text-center">
                        การ์ดแต่งงานออนไลน์</p>
                    <div class="flex justify-center items-center">
                        <img src="/img/icon/Line 2.png" alt=""
                            class="lg:max-w-[400px] sm:max-w-[300px] max-w-[150px] w-full h-auto">
                        <img src="/img/icon/infinity 1.png" alt="" class="max-w-[100px] w-full">
                        <img src="/img/icon/Line 3.png" alt=""
                            class="lg:max-w-[400px] sm:max-w-[300px] max-w-[150px] w-full h-auto">
                    </div>
                    <p class="font-light text-center sm:text-lg w-[80%]"> “ส่งต่อความพิเศษ ด้วยการ์ดเชิญรูปแบบใหม่
                        ไม่ว่าจะเป็นกําหนดการ สถานที่ หรือจะอัปโหลดรูปภาพ แบ่งปันเรื่องราวความรักของคุณก็สามารถทําได้ ”</p>
                </div>

                <div class="flex lg:flex-row flex-col justify-between gap-4 w-full">
                    <div class="w-full h-auto mx-auto "><img src="/img/pic/mobile.png" alt=""
                            class="w-full h-full">
                    </div>
                    <div class="lg:flex lg:flex-col sm:gap-4 gap-2 lg:justify-center items-center grid grid-cols-2 w-full">
                        <div
                            class="rounded-full flex justify-start items-center sm:gap-4 gap-2 bg-white shadow-md p-2 lg:max-w-[300px] w-full">
                            <div class="w-[50px] h-[50px]"><img src="/img/icon/heart-pink.png" alt=""
                                    class="w-full h-full"></div>
                            <p class="lg:text-xl sm:text-lg ">เทรนด์ใหม่</p>
                        </div>
                        <div
                            class="rounded-full flex justify-start items-center sm:gap-4 gap-2 bg-white shadow-md p-2 lg:max-w-[300px] w-full">
                            <div class="w-[50px] h-[50px]"><img src="/img/icon/heart-yellow.png" alt=""
                                    class="w-full h-full"></div>
                            <p class="lg:text-xl sm:text-lg ">สะดวก สะบาย</p>
                        </div>
                        <div
                            class="rounded-full flex justify-start items-center sm:gap-4 gap-2 bg-white shadow-md p-2 lg:max-w-[300px] w-full">
                            <div class="w-[50px] h-[50px]"><img src="/img/icon/heart-blue.png" alt=""
                                    class="w-full h-full"></div>
                            <p class="lg:text-xl sm:text-lg ">ฟังก์ชันครบ</p>
                        </div>
                        <div
                            class="rounded-full flex justify-start items-center sm:gap-4 gap-2 bg-white shadow-md p-2 lg:max-w-[300px] w-full">
                            <div class="w-[50px] h-[50px]"><img src="/img/icon/heart-green.png" alt=""
                                    class="w-full h-full"></div>
                            <p class="lg:text-xl sm:text-lg ">ใช้งานได้ 1 ปี!</p>
                        </div>

                    </div>
                </div>
                <div class="flex lg:justify-end justify-center items-center">
                    <a href="/"
                        class="bg-[#EE0043] px-2 py-1 w-[150px] sm:text-lg rounded-md shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                        ดูเพิ่มเติม</a>
                </div>
            </div>
        </section>

        <section class="max-w-[1536px] w-full mx-auto p-4 px-4 flex flex-col lg:gap-8 gap-6 justify-center items-center">
            <p class="text-[#333333] sm:text-[2.5rem] text-[1.5rem] drop-shadow-xl text-center">
                แบบการ์ดหลายสไตล์</p>

            <div class="grid xl:grid-cols-6 sm:grid-cols-4 grid-cols-2 w-full lg:gap-6 gap-2">
                @for ($i = 0; $i < 2; $i++)
                    <div class="flex flex-col justify-between items-center gap-3 w-full">
                        <div
                            class="w-full text-center max-h-[280px] h-fit sm:p-3 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/card.png" alt="" class="w-full h-full rounded-lg">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">การ์ดแต่งงานมินิมอล</p>
                    </div>
                    <div class="flex flex-col justify-between items-center gap-3 w-full">
                        <div
                            class="w-full text-center max-h-[280px] h-fit sm:p-3 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/card.png" alt="" class="w-full h-full rounded-lg">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">การ์ดแต่งงานดอกไม้</p>
                    </div>
                    <div class="flex flex-col justify-between items-center gap-3 w-full  h-full">
                        <div
                            class="w-full text-center max-h-[280px] h-fit sm:p-3 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/d-2.png" alt="" class="w-full h-full rounded-lg ">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">การ์ดแต่งงานเรียบหรู</p>
                    </div>
                    <div class="flex flex-col justify-between items-center gap-3 w-full">
                        <div
                            class="w-full text-center max-h-[280px] h-fit sm:p-3 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/download (2) 2.png" alt="" class="w-full h-full rounded-lg">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">การ์ดแต่งงานอีสาน</p>
                    </div>
                    <div class="flex flex-col justify-between items-center gap-3 w-full">
                        <div
                            class="w-full text-center max-h-[280px] h-fit sm:p-3 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/download (2) 1.png" alt="" class="w-full h-full rounded-lg">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">การ์ดงานบุญดอกไม้</p>
                    </div>
                    <div class="flex flex-col justify-between items-center gap-3 w-full">
                        <div
                            class="w-full text-center max-h-[280px] h-fit sm:p-3 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/d-3.jpg" alt="" class="w-full h-full rounded-lg">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">การ์ดงานบุญดอกไม้</p>
                    </div>
                @endfor
            </div>

            <div class="flex lg:justify-end justify-center items-center">
                <a href="/"
                    class="bg-[#EE0043] px-2 py-1 w-[150px] sm:text-lg rounded-md shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                    ดูเพิ่มเติม</a>
            </div>
        </section>

        <section class="max-w-[1536px] w-full mx-auto p-4 px-4 flex flex-col lg:gap-8 gap-6 justify-center items-center">
            <p class="text-[#333333] sm:text-[2.5rem] text-[1.5rem] drop-shadow-xl text-center">
                แบบของชำร่วย</p>

            <div class="grid xl:grid-cols-4 sm:grid-cols-3 grid-cols-2 w-full xl:gap-6 gap-2">
                @for ($i = 0; $i < 1; $i++)
                    <div class=" flex flex-col justify-between items-center gap-3 w-full">
                        <div class="w-full text-center h-[280px] sm:p-4 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/wedding1.jpg" alt=""
                                class="w-full h-full rounded-lg object-cover">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">แก้วน้ำเซรามิก</p>
                    </div>
                    <div class=" flex flex-col justify-between items-center gap-3 w-full">
                        <div class="w-full text-center h-[280px] sm:p-4 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/wedding3.jpg" alt=""
                                class="w-full h-full rounded-lg object-cover">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">กระเป๋าผ้าพิมพ์ลาย (เล็ก)</p>
                    </div>
                    <div class=" flex flex-col justify-between items-center gap-3 w-full">
                        <div class="w-full text-center h-[280px] sm:p-4 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/wedding2.webp" alt=""
                                class="w-full h-full rounded-lg object-cover">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">เข็มกลัด</p>
                    </div>
                    <div class=" flex flex-col justify-between items-center gap-3 w-full">
                        <div class="w-full text-center h-[280px] sm:p-4 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/download (2) 2.png" alt=""
                                class="w-full h-full rounded-lg object-cover">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">ช้อน ส้อม</p>
                    </div>
                    <div class=" flex flex-col justify-between items-center gap-3 w-full">
                        <div class="w-full text-center h-[280px] sm:p-4 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/download (2) 1.png" alt=""
                                class="w-full h-full rounded-lg object-cover">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">ตะเกียบ</p>
                    </div>
                    <div class=" flex flex-col justify-between items-center gap-3 w-full">
                        <div class="w-full text-center h-[280px] sm:p-4 p-1 rounded-lg flex justify-center items-center">
                            <img src="/img/pic/d-3.jpg" alt="" class="w-full h-full rounded-lg object-cover">
                        </div>
                        <p class="text-[#333333] sm:text-justify font-light">ที่เปิดขวด</p>
                    </div>
                @endfor
            </div>

            <div class="flex lg:justify-end justify-center items-center">
                <a href="/"
                    class="bg-[#EE0043] px-2 py-1 w-[150px] sm:text-lg rounded-md shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                    ดูเพิ่มเติม</a>
            </div>
        </section>

        <section class=" p-4 px-4 flex flex-col lg:gap-8 gap-6 justify-center items-center ">
            <div
                class="border-3 border-[#D4941E] mx-auto lg:rounded-tr-[150px] rounded-tr-[80px] lg:rounded-bl-[150px] rounded-bl-[80px]  p-4 py-8 max-w-[1536px] w-full flex  flex-col gap-6 justify-center relative  ">
                <div class="md:max-w-[80%] w-full m-auto ">
                    <p
                        class="text-[#333333] lg:text-[2rem] sm:text-[1.8rem] text-[1.5rem] drop-shadow-xl xl:text-left text-center">
                        ขอให้เราเป็นส่วนหนึ่งในวันสำคัญของคุณ</p>
                    <div class="flex justify-between lg:flex-row flex-col gap-6">
                        <div class="flex flex-col sm:gap-16 gap-8 w-full mt-6 lg:items-start items-center">
                            <div class="flex flex-col gap-6 justify-start sm:mx-8">
                                <a href="/" class="flex justify-start gap-4 items-center">
                                    <div class="w-[50px] h-[50px]">
                                        <img src="/img/icon/facebook.png" alt="" class="w-full h-full">
                                    </div>
                                    <p class="md:text-2xl text-xl">K&M Cardhose</p>
                                </a>
                                <a href="/" class="flex justify-start gap-4 items-center">
                                    <div class="w-[50px] h-[50px]">
                                        <img src="/img/icon/line.png" alt="" class="w-full h-full">
                                    </div>
                                    <p class="md:text-2xl text-xl">@kmcardhouse</p>
                                </a>
                                <a href="/" class="flex justify-start gap-4 items-center">
                                    <div class="w-[50px] h-[50px]">
                                        <img src="/img/icon/phone.png" alt="" class="w-full h-full">
                                    </div>
                                    <p class="md:text-2xl text-xl">098-XXX-XXXX</p>
                                </a>

                            </div>
                            <div class="flex justify-start items-center mx-8">
                                <a href="/"
                                    class="bg-[#EE0043] px-4 py-2 w-[250px] sm:text-3xl text-2xl rounded-md shadow-md text-center text-white hover:text-[#EE0043] hover:bg-white border-2 border-[#EE0043] transition duration-300 ease-in-out">
                                    สั่งพิมพ์ด่วน</a>
                            </div>
                        </div>

                        <div class="max-w-[600px] w-full h-auto">
                            <img src="/img/pic/Group 13.png" alt="" class="w-full h-auto">
                        </div>
                    </div>
                </div>
                <div
                    class="absolute sm:-top-20 -top-25 -left-40 sm:w-fit w-[70%] drop-shadow-md sm:block hidden sm:rotate-0 rotate-180">
                    <img src="/img/pic/87364.png" alt="" class="w-full h-full">
                </div>
            </div>
        </section>
    </div>
@endsection


@section('script')
    @vite('resources/js/home/swiper.js')
    {{-- @vite('resources/js/home/dropdown.js') --}}
@endsection
