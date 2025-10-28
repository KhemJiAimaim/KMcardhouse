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
            class="flex flex-col bg-white lg:p-6 p-4 rounded-xl shadow 2xl:max-w-[1536px] lg:max-w-[90%] w-full mx-auto md:gap-20 gap-8">
            <p class="xl:text-3xl text-2xl font-medium text-left">วิธีสั่งพิมพ์</p>


            <div class="flex flex-col gap-4">
                <div class="md:max-w-[50%] w-full h-full mx-auto">
                    <img src="/img/pic/mobile (1).png" alt="" class="w-full h-full drop-shadow-lg">
                </div>
                <p class="text-left lg:text-xl text-lg">สั่งผ่าน Line หริอ Facebook</p>
                <ul class="flex flex-col justify-center items-start gap-2 list-out w-[95%] ml-auto">
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s</li>
                    
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s</li>
                </ul>
            </div>

            <div class="flex flex-col gap-4">
                <div class="md:max-w-[50%] w-full h-full mx-auto">
                    <img src="/img/pic/mobile (1).png" alt="" class="w-full h-full drop-shadow-lg">
                </div>
                <p class="text-left lg:text-xl text-lg">เตรียมแบบการ์ดที่ต้องการ </p>
                <ul class="flex flex-col justify-center items-start gap-2 list-out w-[95%] ml-auto">
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s</li>
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem ipsum, dolor sit amet consectetur
                        adipisicing elit. Ipsam ex quibusdam explicabo dolorem iste iure laborum nisi soluta. Consequuntur,
                        quisquam voluptate error, laboriosam suscipit doloribus officiis ratione facilis culpa perspiciatis
                        veniam placeat temporibus architecto magnam. Adipisci consectetur maiores, optio numquam
                        exercitationem, tenetur distinctio provident iste modi aliquid reprehenderit et? Quae, ipsa ad
                        distinctio quod dolorem vel modi, fuga eius, sint labore magnam magni maiores dolor consequuntur
                        officiis necessitatibus tempora officia doloribus voluptatibus reiciendis harum mollitia blanditiis!
                        Asperiores corporis dolores reiciendis? Vero nulla quasi optio veniam voluptatum obcaecati
                        laudantium maiores, aperiam laborum! Qui architecto quos quo non animi modi, laboriosam iusto ex ab
                        rem consequuntur, aliquid, debitis porro aliquam tenetur perferendis! Quam earum dolor inventore,
                        sapiente, mollitia distinctio consequatur ullam minus excepturi natus officia fuga suscipit eveniet
                        rem minima ad magni id saepe omnis consectetur assumenda</li>
                    <li class="2xl:text-lg text-base font-light list-disc">Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s</li>
                </ul>
            </div>
        </div>
    </div>
@endsection


@section('script')
    {{-- @vite('resources/js/allCard/modal.js') --}}
@endsection
