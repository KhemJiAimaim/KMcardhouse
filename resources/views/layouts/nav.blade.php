<nav class="h-[50px] bg-[#EE0043] shadow-md  items-center xl:px-8 lg:px-4 py-1 fixed w-full z-[89] transition-all duration-100 my-3"
    id="navbar">
    <div class="max-w-[1536px] w-full mx-auto flex justify-end">
        <div class=" 2xl:w-[60%] lg:w-[90%] w-full">
            <div class="flex justify-between items-center w-full px-4  md:hidden">
                <div class="max-w-[120px] w-full h-auto md:hidden">
                    <img src="/img/logo/Vector.png" alt="" class="w-full h-full">
                </div>

                <button data-collapse-toggle="navbar-dropdown" type="button"
                    class="mobile-menu-button inline-flex items-center py-2 w-12 h-10 justify-center md:hidden"
                    aria-controls="navbar-dropdown" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="ham hamRotate ham1" viewBox="0 0 100 100" width="80"
                        onclick="this.classList.toggle('active')">
                        <path class="line top"
                            d="m 30,33 h 40 c 0,0 9.044436,-0.654587 9.044436,-8.508902 0,-7.854315 -8.024349,-11.958003 -14.89975,-10.85914 -6.875401,1.098863 -13.637059,4.171617 -13.637059,16.368042 v 40" />
                        <path class="line middle" d="m 30,50 h 40" />
                        <path class="line bottom"
                            d="m 30,67 h 40 c 12.796276,0 15.357889,-11.717785 15.357889,-26.851538 0,-15.133752 -4.786586,-27.274118 -16.667516,-27.274118 -11.88093,0 -18.499247,6.994427 -18.435284,17.125656 l 0.252538,40" />
                    </svg>
                </button>
            </div>

            {{-- MENU --}}
            <div class="flex justify-between xl:text-lg text-sm items-center max-md:hidden font-kanit font-[300] ">
                <a href="/" class="flex justify-center max-w-[150px] w-full">
                    <div id="text_menu"
                        class="{{ request()->is('/') ? 'border-b-2 border-white' : '' }} relative text-white font-medium hover:text-white cursor-pointer transition-all ease-in-out before:transition-[width] before:ease-in-out before:duration-300 before:absolute before:bg-white  before:origin-center before:h-[2px] before:w-0 hover:before:w-[50%] before:bottom-0 before:left-[50%] after:transition-[width] after:ease-in-out after:duration-300 after:absolute after:bg-white after:origin-center after:h-[2px] after:w-0 hover:after:w-[50%] after:bottom-0 after:right-[50%]  {{ request()->is('/') ? 'border-b-2 border-white' : '' }}">
                        หน้าแรก
                    </div>
                </a>
                <div class="flex flex-col justify-center max-w-[180px] w-full relative items-center">
                    <div id="open_menu"
                        class="{{ request()->is('card_type') ? 'border-b-2 border-white' : '' }} items-center group w-full flex justify-between relative text-white font-medium hover:text-white cursor-pointer transition-all ease-in-out before:transition-[width] before:ease-in-out before:duration-300 before:absolute before:bg-white before:origin-center before:h-[2px] before:w-0 hover:before:w-[50%] before:bottom-0 before:left-[50%] after:transition-[width] after:ease-in-out after:duration-300 after:absolute after:bg-white after:origin-center after:h-[2px] after:w-0 hover:after:w-[50%] after:bottom-0 after:right-[50%]">
                        <p>รูปแบบการ์ด</p>
                        <div class="w-8 h-8">
                            <img src="/img/icon/dropdown.png" alt="" id="arrow-up"
                                class="w-full h-full transition duration-300 ease-in-out transform">
                        </div>
                    </div>

                    <div id="card_menu"
                        class="absolute origin-top top-12 bg-white border-2 border-[#EE0043] rounded-sm w-[200px] max-h-[300px] left-0 overflow-y-auto transition-all duration-300 ease-in-out opacity-0 -translate-y-2 invisible flex flex-col">
                        <a href="{{ route('card_type') }}"
                            class="{{ request()->is('card_type') ? 'bg-[#EE0043] text-white' : 'hover:bg-[#EE0043] hover:text-white transition-all duration-300 ease-in-out' }} text-base p-2">การ์ดงานแต่ง</a>
                        <a href="{{ route('card_type') }}"
                            class="{{ request()->is('card_type') ? 'bg-[#EE0043] text-white' : 'hover:bg-[#EE0043] hover:text-white transition-all duration-300 ease-in-out' }} text-base p-2">การ์ดงานบวช</a>
                    </div>

                </div>

                <a href="{{ route('card_online') }}" class="flex justify-center max-w-[150px] w-full">
                    <div id="text_menu"
                        class="{{ request()->is('card_online') ? 'border-b-2 border-white' : '' }} relative text-white font-medium hover:text-white cursor-pointer transition-all ease-in-out before:transition-[width] before:ease-in-out before:duration-300 before:absolute before:bg-white  before:origin-center before:h-[2px] before:w-0 hover:before:w-[50%] before:bottom-0 before:left-[50%] after:transition-[width] after:ease-in-out after:duration-300 after:absolute after:bg-white after:origin-center after:h-[2px] after:w-0 hover:after:w-[50%] after:bottom-0 after:right-[50%]  {{ request()->is('card_online') ? 'border-b-2 border-white' : '' }}">
                        การ์ดออนไลน์
                    </div>
                </a>
                <a href="{{ route('souvenirs') }}" class="flex justify-center max-w-[150px] w-full">
                    <div id="text_menu"
                        class="{{ request()->is('souvenirs') ? 'border-b-2 border-white' : '' }} relative text-white font-medium hover:text-white cursor-pointer transition-all ease-in-out before:transition-[width] before:ease-in-out before:duration-300 before:absolute before:bg-white  before:origin-center before:h-[2px] before:w-0 hover:before:w-[50%] before:bottom-0 before:left-[50%] after:transition-[width] after:ease-in-out after:duration-300 after:absolute after:bg-white after:origin-center after:h-[2px] after:w-0 hover:after:w-[50%] after:bottom-0 after:right-[50%]  {{ request()->is('souvenirs') ? 'border-b-2 border-white' : '' }}">
                        ของชำร่วย
                    </div>
                </a>
                <a href="{{ route('order_print') }}" class="flex justify-center max-w-[150px] w-full">
                    <div id="text_menu"
                        class="{{ request()->is('order_print') ? 'border-b-2 border-white' : '' }} relative text-white font-medium hover:text-white cursor-pointer transition-all ease-in-out before:transition-[width] before:ease-in-out before:duration-300 before:absolute before:bg-white  before:origin-center before:h-[2px] before:w-0 hover:before:w-[50%] before:bottom-0 before:left-[50%] after:transition-[width] after:ease-in-out after:duration-300 after:absolute after:bg-white after:origin-center after:h-[2px] after:w-0 hover:after:w-[50%] after:bottom-0 after:right-[50%]  {{ request()->is('order_print') ? 'border-b-2 border-white' : '' }}">
                        วิธีสั่งพิมพ์
                    </div>
                </a>
                <a href="{{ route('about_us') }}" class="flex justify-center max-w-[150px] w-full">
                    <div id="text_menu"
                        class="{{ request()->is('about_us') ? 'border-b-2 border-white' : '' }} relative text-white font-medium hover:text-white cursor-pointer transition-all ease-in-out before:transition-[width] before:ease-in-out before:duration-300 before:absolute before:bg-white  before:origin-center before:h-[2px] before:w-0 hover:before:w-[50%] before:bottom-0 before:left-[50%] after:transition-[width] after:ease-in-out after:duration-300 after:absolute after:bg-white after:origin-center after:h-[2px] after:w-0 hover:after:w-[50%] after:bottom-0 after:right-[50%]  {{ request()->is('about_us') ? 'border-b-2 border-white' : '' }}">
                        เกี่ยวกับเรา
                    </div>
                </a>

                {{-- EN TH --}}
                <div class="w-1/6 flex justify-end max-md:hidden relative px-4">
                    <div id="lang-EN" class="rounded-md bg-white p-2 flex flex-col shadow-md gap-y-2 ">
                        <div class="flex justify-between items-center cursor-pointer gap-3" id="open_leng_ENTH">
                            <div class="w-[35px] h-full">
                                <img src="/img/icon/flag-th.png" alt=""
                                    class="w-full h-full shadow-md hover:scale-105 transition duration-100 ease-in-out">
                            </div>
                            <div class="w-[35px] h-full ">
                                <img src="/img/icon/flag-us.png" alt=""
                                    class="w-full h-full shadow-md hover:scale-105 transition duration-100 ease-in-out opacity-40">
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</nav>


<div class="m-nav inset-0 shadow-md overflow-hidden z-[1000] flex justify-end fixed bg-black/50 backdrop-blur-sm ">
    <div class="w-[50%] max-sm:w-[80%] h-full bg-slate-50 p-2 px-4 flex flex-col ">
        <div class="flex justify-end">
            <div class="w-8 h-8 cursor-pointer hover:scale-110 transition-opacity duration-200" id="close-cate">
                <img src="/img/icon/close.png" alt="Close Icon" class="w-full h-full">
            </div>
        </div>
        <div class="flex flex-col gap-y-8 flex-grow mt-4">
            <div class="w-full ">
                <div class=" max-w-[200px] w-full h-auto mx-auto flex lg:justify-start"><img src="/img/logo/logo.png"
                        alt="" class="w-full h-full"></div>
            </div>
            {{-- MENU --}}
            <div class="w-full flex justify-start flex-col text-base gap-y-2 font-normal">
                <a href="/"
                    class="{{ request()->is('/') ? 'bg-[#EE0043] text-white ' : '' }} flex justify-start p-2 rounded-md hover:text-white hover:bg-[#EE0043]">
                    <div class="">
                        หน้าแรก
                    </div>
                </a>
                <hr>
                <div class="flex flex-col z-[1000]">
                    <div
                        class="flex justify-between items-center gap-4 w-full {{ request()->is('service*') ? 'bg-[#EE0043] text-white ' : '' }} hover:text-white hover:bg-[#EE0043] p-2 rounded-md group">
                        <a href="{{ route('card_type') }}" class=" flex justify-start   ">
                            <div class="">
                                รูปแบบการ์ด
                            </div>
                        </a>

                    </div>

                    <div id="submenu-m"
                        class=" w-full rounded-sm pl-4 scale-95 transition-transform ease-in-out duration-300 flex flex-col font-light text-base capitalize gap-1">
                        <a href="{{ route('card_type') }}"
                            class="p-1 hover:text-white rounded-md hover:bg-[#EE0043] {{ request()->routeIs('card_type') ? 'bg-[#EE0043] text-white' : '' }}">
                            การ์ดงานแต่ง
                        </a>
                        <hr>
                        <a href="{{ route('card_type') }}"
                            class="p-1 hover:text-white rounded-md hover:bg-[#EE0043] {{ request()->routeIs('card_type') ? 'bg-[#EE0043] text-white' : '' }}">
                            การ์ดงานบวช
                        </a>


                    </div>
                </div>
                <hr>
                <a href="{{ route('card_online') }}"
                    class="{{ request()->is('card_online') ? 'bg-[#EE0043] text-white' : '' }} flex justify-start p-2 rounded-md hover:text-white hover:bg-[#EE0043]">
                    <div class="">
                        การ์ดออนไลน์
                    </div>
                </a>

                <hr>
                <a href="{{ route('souvenirs') }}"
                    class="{{ request()->is('souvenirs') ? 'bg-[#EE0043] text-white ' : '' }} flex justify-start p-2 rounded-md hover:text-white hover:bg-[#EE0043] ">
                    <div class="">
                        ของชำร่วย
                    </div>
                </a>
                <hr>
                <a href="{{ route('order_print') }}"
                    class="{{ request()->is('order_print') ? 'bg-[#EE0043] text-white ' : '' }} flex justify-start p-2 rounded-md hover:text-white hover:bg-[#EE0043] ">
                    <div class="">

                        วิธีสั่งพิมพ์
                    </div>
                </a>
                <hr>
                <a href="{{ route('about_us') }}"
                    class="{{ request()->is('about_us') ? 'bg-[#EE0043] text-white ' : '' }} flex justify-start p-2 rounded-md hover:text-white hover:bg-[#EE0043] ">
                    <div class="">

                        เกี่ยวกับเรา
                    </div>
                </a>
                <hr>

            </div>

            {{-- EN TH --}}
            <div class="w-full flex justify-center  relative px-4">
                <div id="lang-EN" class="rounded-md bg-white p-2 flex flex-col shadow-md gap-y-2 ">
                    <div class="flex justify-between items-center cursor-pointer gap-3" id="open_leng_ENTH">
                        <div class="w-[35px] h-full">
                            <img src="/img/icon/flag-th.png" alt=""
                                class="w-full h-full shadow-md hover:scale-105 transition duration-100 ease-in-out">
                        </div>
                        <div class="w-[35px] h-full ">
                            <img src="/img/icon/flag-us.png" alt=""
                                class="w-full h-full shadow-md hover:scale-105 transition duration-100 ease-in-out opacity-40">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


@vite('resources/js/navbar/navbar.js')
@vite('resources/js/navbar/navbarM.js')
