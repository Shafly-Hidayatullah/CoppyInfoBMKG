@extends('components.mobile')

@section('content')
<div class="px-6 py-4">

    <!-- Search Bar -->
    <div class="w-full ">
        <div class="bg-white shadow-md rounded-full px-4 py-2 flex items-center">
            <input 
                type="text" 
                placeholder="Cuaca di Gunung Anyar"
                class="flex-1 outline-none text-sm"
            >
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.5 14H14.71L14.43 13.73C15.444 12.5541 16.0012 11.0527 16 9.5C16 8.21442 15.6188 6.95772 14.9046 5.8888C14.1903 4.81988 13.1752 3.98676 11.9874 3.49479C10.7997 3.00282 9.49279 2.87409 8.23192 3.1249C6.97104 3.3757 5.81285 3.99477 4.90381 4.90381C3.99477 5.81285 3.3757 6.97104 3.1249 8.23192C2.87409 9.49279 3.00282 10.7997 3.49479 11.9874C3.98676 13.1752 4.81988 14.1903 5.8888 14.9046C6.95772 15.6188 8.21442 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" fill="#444444"/>
            </svg>
        </div>
    </div>

    <!-- Main Temperature -->
    <div class="mt-6">
        <div class="flex items-center justify-between mt-2">
            <div>
                <h2 class="text-xl font-semibold">Semolowaru</h2>
                <p class="text-6xl font-bold">30°</p>
                <p class="text-sm mt-1">Berawan &nbsp;&nbsp; 24°/33°</p>
            </div>
            <svg width="120" height="120" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_1_145)">
                    <g filter="url(#filter0_d_1_145)">
                        <path d="M13.8393 6.24617C14.0145 6.34754 14.2406 6.30015 14.351 6.13051L14.7733 5.48155C14.9088 5.27331 14.851 4.99393 14.636 4.8695C14.421 4.74506 14.1487 4.83355 14.0357 5.05481L13.6837 5.74441C13.5916 5.92467 13.6642 6.1448 13.8393 6.24617Z" fill="#FFD400"/>
                        <path d="M10.3391 5.30932C10.5415 5.30932 10.7139 5.15486 10.7243 4.95271L10.7643 4.17817C10.777 3.93081 10.5868 3.71875 10.3391 3.71875C10.0914 3.71875 9.90114 3.93081 9.91389 4.17817L9.95384 4.95271C9.96426 5.15486 10.1367 5.30932 10.3391 5.30932Z" fill="#FFD400"/>
                        <path d="M6.83883 6.24617C7.014 6.1448 7.08653 5.92467 6.99449 5.74441L6.64243 5.05481C6.52946 4.83355 6.25719 4.74506 6.04216 4.8695C5.82713 4.99393 5.76934 5.27331 5.90485 5.48155L6.32715 6.13051C6.43753 6.30015 6.66365 6.34754 6.83883 6.24617Z" fill="#FFD400"/>
                        <path d="M4.27742 8.80758C4.37879 8.6324 4.3314 8.40628 4.16176 8.2959L3.5128 7.8736C3.30456 7.73809 3.02518 7.79588 2.90075 8.01091C2.77631 8.22594 2.8648 8.49821 3.08606 8.61118L3.77566 8.96325C3.95592 9.05528 4.17605 8.98276 4.27742 8.80758Z" fill="#FFD400"/>
                        <path d="M2.98396 11.9226C3.18611 11.933 3.34057 12.1054 3.34057 12.3078C3.34057 12.5103 3.18611 12.6826 2.98396 12.6931L2.20942 12.733C1.96206 12.7458 1.75 12.5555 1.75 12.3078C1.75 12.0601 1.96206 11.8699 2.20942 11.8826L2.98396 11.9226Z" fill="#FFD400"/>
                        <path d="M14.3274 7.98019C13.2787 7.01331 11.8779 6.42272 10.3391 6.42272C7.08883 6.42272 4.45397 9.05758 4.45397 12.3078C4.45397 12.5454 4.46804 12.7796 4.4954 13.0097C5.44654 12.3878 6.58334 12.0262 7.8046 12.0262C8.29986 12.0262 8.78194 12.0858 9.24372 12.1985C10.266 10.1686 12.1036 8.61867 14.3274 7.98019Z" fill="#FFD400"/>
                    </g>
                    <g filter="url(#filter1_di_1_145)">
                        <path d="M7.80455 23.4313C4.84951 23.4313 2.45398 21.0358 2.45398 18.0808C2.45398 15.1257 4.84951 12.7302 7.80455 12.7302C8.4453 12.7302 9.05974 12.8428 9.62915 13.0493C10.7526 10.3014 13.4526 8.36523 16.6048 8.36523C20.7652 8.36523 24.1379 11.7379 24.1379 15.8983C24.1379 16.0816 24.1313 16.2633 24.1185 16.4433C25.3766 17.0226 26.25 18.2945 26.25 19.7704C26.25 21.7923 24.6109 23.4313 22.589 23.4313H7.80455Z" fill="white"/>
                    </g>
                </g>
                <defs>
                    <filter id="filter0_d_1_145" x="-1.48077" y="1.5649" width="21.7116" height="17.9064" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dx="1.07692" dy="2.15385"/>
                        <feGaussianBlur stdDeviation="2.15385"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0.85098 0 0 0 0 0.85098 0 0 0 0 0.85098 0 0 0 1 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1_145"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1_145" result="shape"/>
                    </filter>
                    <filter id="filter1_di_1_145" x="0.953979" y="7.36523" width="27.796" height="19.0659" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dx="0.5" dy="1"/>
                        <feGaussianBlur stdDeviation="1"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 1 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1_145"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1_145" result="shape"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dx="0.5" dy="1"/>
                        <feGaussianBlur stdDeviation="2"/>
                        <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0.5 0"/>
                        <feBlend mode="normal" in2="shape" result="effect2_innerShadow_1_145"/>
                    </filter>
                    <clipPath id="clip0_1_145">
                        <rect width="28" height="28" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
    </div>

    <!-- Alert Box -->
    <div class="bg-yellow-300 rounded-xl px-4 py-3 mt-5 shadow-md relative">
        <p class="text-sm">Akan terjadi hujan pada pukul 14:00, persiapkan payung.</p>
        <div class="absolute right-4 top-1/2 -translate-y-1/2">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.72495 21C2.54162 21 2.37495 20.9543 2.22495 20.863C2.07495 20.7717 1.95829 20.6507 1.87495 20.5C1.79162 20.3493 1.74595 20.1867 1.73795 20.012C1.72995 19.8373 1.77562 19.6667 1.87495 19.5L11.125 3.5C11.225 3.33333 11.3543 3.20833 11.513 3.125C11.6716 3.04167 11.834 3 12 3C12.166 3 12.3286 3.04167 12.488 3.125C12.6473 3.20833 12.7763 3.33333 12.875 3.5L22.125 19.5C22.225 19.6667 22.271 19.8377 22.263 20.013C22.255 20.1883 22.209 20.3507 22.125 20.5C22.041 20.6493 21.9243 20.7703 21.775 20.863C21.6256 20.9557 21.459 21.0013 21.275 21H2.72495ZM12 18C12.2833 18 12.521 17.904 12.713 17.712C12.905 17.52 13.0006 17.2827 13 17C12.9993 16.7173 12.9033 16.48 12.712 16.288C12.5206 16.096 12.2833 16 12 16C11.7166 16 11.4793 16.096 11.288 16.288C11.0966 16.48 11.0006 16.7173 11 17C10.9993 17.2827 11.0953 17.5203 11.288 17.713C11.4806 17.9057 11.718 18.0013 12 18ZM12 15C12.2833 15 12.521 14.904 12.713 14.712C12.905 14.52 13.0006 14.2827 13 14V11C13 10.7167 12.904 10.4793 12.712 10.288C12.52 10.0967 12.2826 10.0007 12 10C11.7173 9.99933 11.48 10.0953 11.288 10.288C11.096 10.4807 11 10.718 11 11V14C11 14.2833 11.096 14.521 11.288 14.713C11.48 14.905 11.7173 15.0007 12 15Z" fill="#444444"/>
            </svg>
        </div>
    </div>

    <!-- Hourly Forecast -->
    <div class="bg-white shadow-md rounded-2xl px-4 py-3 mt-6">
        <div class="flex justify-between">
            @foreach (['13:00','14:00','15:00','16:00','17:00','18:00'] as $time)
                <div class="flex flex-col items-center text-xs">
                    <p>{{ $time }}</p>
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1_145)">
                            <g filter="url(#filter0_d_1_145)">
                                <path d="M13.8393 6.24617C14.0145 6.34754 14.2406 6.30015 14.351 6.13051L14.7733 5.48155C14.9088 5.27331 14.851 4.99393 14.636 4.8695C14.421 4.74506 14.1487 4.83355 14.0357 5.05481L13.6837 5.74441C13.5916 5.92467 13.6642 6.1448 13.8393 6.24617Z" fill="#FFD400"/>
                                <path d="M10.3391 5.30932C10.5415 5.30932 10.7139 5.15486 10.7243 4.95271L10.7643 4.17817C10.777 3.93081 10.5868 3.71875 10.3391 3.71875C10.0914 3.71875 9.90114 3.93081 9.91389 4.17817L9.95384 4.95271C9.96426 5.15486 10.1367 5.30932 10.3391 5.30932Z" fill="#FFD400"/>
                                <path d="M6.83883 6.24617C7.014 6.1448 7.08653 5.92467 6.99449 5.74441L6.64243 5.05481C6.52946 4.83355 6.25719 4.74506 6.04216 4.8695C5.82713 4.99393 5.76934 5.27331 5.90485 5.48155L6.32715 6.13051C6.43753 6.30015 6.66365 6.34754 6.83883 6.24617Z" fill="#FFD400"/>
                                <path d="M4.27742 8.80758C4.37879 8.6324 4.3314 8.40628 4.16176 8.2959L3.5128 7.8736C3.30456 7.73809 3.02518 7.79588 2.90075 8.01091C2.77631 8.22594 2.8648 8.49821 3.08606 8.61118L3.77566 8.96325C3.95592 9.05528 4.17605 8.98276 4.27742 8.80758Z" fill="#FFD400"/>
                                <path d="M2.98396 11.9226C3.18611 11.933 3.34057 12.1054 3.34057 12.3078C3.34057 12.5103 3.18611 12.6826 2.98396 12.6931L2.20942 12.733C1.96206 12.7458 1.75 12.5555 1.75 12.3078C1.75 12.0601 1.96206 11.8699 2.20942 11.8826L2.98396 11.9226Z" fill="#FFD400"/>
                                <path d="M14.3274 7.98019C13.2787 7.01331 11.8779 6.42272 10.3391 6.42272C7.08883 6.42272 4.45397 9.05758 4.45397 12.3078C4.45397 12.5454 4.46804 12.7796 4.4954 13.0097C5.44654 12.3878 6.58334 12.0262 7.8046 12.0262C8.29986 12.0262 8.78194 12.0858 9.24372 12.1985C10.266 10.1686 12.1036 8.61867 14.3274 7.98019Z" fill="#FFD400"/>
                            </g>
                            <g filter="url(#filter1_di_1_145)">
                                <path d="M7.80455 23.4313C4.84951 23.4313 2.45398 21.0358 2.45398 18.0808C2.45398 15.1257 4.84951 12.7302 7.80455 12.7302C8.4453 12.7302 9.05974 12.8428 9.62915 13.0493C10.7526 10.3014 13.4526 8.36523 16.6048 8.36523C20.7652 8.36523 24.1379 11.7379 24.1379 15.8983C24.1379 16.0816 24.1313 16.2633 24.1185 16.4433C25.3766 17.0226 26.25 18.2945 26.25 19.7704C26.25 21.7923 24.6109 23.4313 22.589 23.4313H7.80455Z" fill="white"/>
                            </g>
                        </g>    
                        <defs>
                            <filter id="filter0_d_1_145" x="-1.48077" y="1.5649" width="21.7116" height="17.9064" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                <feOffset dx="1.07692" dy="2.15385"/>
                                <feGaussianBlur stdDeviation="2.15385"/>
                                <feComposite in2="hardAlpha" operator="out"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0.85098 0 0 0 0 0.85098 0 0 0 0 0.85098 0 0 0 1 0"/>
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1_145"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1_145" result="shape"/>
                            </filter>
                            <filter id="filter1_di_1_145" x="0.953979" y="7.36523" width="27.796" height="19.0659" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                <feOffset dx="0.5" dy="1"/>
                                <feGaussianBlur stdDeviation="1"/>
                                <feComposite in2="hardAlpha" operator="out"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 1 0"/>
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1_145"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1_145" result="shape"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                <feOffset dx="0.5" dy="1"/>
                                <feGaussianBlur stdDeviation="2"/>
                                <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0.5 0"/>
                                <feBlend mode="normal" in2="shape" result="effect2_innerShadow_1_145"/>
                            </filter>
                            <clipPath id="clip0_1_145">
                                <rect width="28" height="28" fill="white"/>
                            </clipPath> 
                        </defs> 
                    </svg>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 5-Day Forecast -->
    <div class="bg-white shadow-md rounded-2xl px-5 py-4 mt-6">
        <h3 class="font-bold text-lg mb-3">Perkiraan Cuaca 5 Hari Kedepan</h3>
        @foreach ([
            ['Hari Ini','24°/33°'],
            ['Besok','24°/32°'],
            ['Senin','25°/33°'],
            ['Selasa','26°/34°'],
            ['Rabu','24°/33°'],
        ] as $row)
            <div class="grid grid-cols-[1fr_60px_auto] items-center py-2 gap-2">
                <span class="">{{ $row[0] }}</span>
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1_145)">
                            <g filter="url(#filter0_d_1_145)">
                                <path d="M13.8393 6.24617C14.0145 6.34754 14.2406 6.30015 14.351 6.13051L14.7733 5.48155C14.9088 5.27331 14.851 4.99393 14.636 4.8695C14.421 4.74506 14.1487 4.83355 14.0357 5.05481L13.6837 5.74441C13.5916 5.92467 13.6642 6.1448 13.8393 6.24617Z" fill="#FFD400"/>
                                <path d="M10.3391 5.30932C10.5415 5.30932 10.7139 5.15486 10.7243 4.95271L10.7643 4.17817C10.777 3.93081 10.5868 3.71875 10.3391 3.71875C10.0914 3.71875 9.90114 3.93081 9.91389 4.17817L9.95384 4.95271C9.96426 5.15486 10.1367 5.30932 10.3391 5.30932Z" fill="#FFD400"/>
                                <path d="M6.83883 6.24617C7.014 6.1448 7.08653 5.92467 6.99449 5.74441L6.64243 5.05481C6.52946 4.83355 6.25719 4.74506 6.04216 4.8695C5.82713 4.99393 5.76934 5.27331 5.90485 5.48155L6.32715 6.13051C6.43753 6.30015 6.66365 6.34754 6.83883 6.24617Z" fill="#FFD400"/>
                                <path d="M4.27742 8.80758C4.37879 8.6324 4.3314 8.40628 4.16176 8.2959L3.5128 7.8736C3.30456 7.73809 3.02518 7.79588 2.90075 8.01091C2.77631 8.22594 2.8648 8.49821 3.08606 8.61118L3.77566 8.96325C3.95592 9.05528 4.17605 8.98276 4.27742 8.80758Z" fill="#FFD400"/>
                                <path d="M2.98396 11.9226C3.18611 11.933 3.34057 12.1054 3.34057 12.3078C3.34057 12.5103 3.18611 12.6826 2.98396 12.6931L2.20942 12.733C1.96206 12.7458 1.75 12.5555 1.75 12.3078C1.75 12.0601 1.96206 11.8699 2.20942 11.8826L2.98396 11.9226Z" fill="#FFD400"/>
                                <path d="M14.3274 7.98019C13.2787 7.01331 11.8779 6.42272 10.3391 6.42272C7.08883 6.42272 4.45397 9.05758 4.45397 12.3078C4.45397 12.5454 4.46804 12.7796 4.4954 13.0097C5.44654 12.3878 6.58334 12.0262 7.8046 12.0262C8.29986 12.0262 8.78194 12.0858 9.24372 12.1985C10.266 10.1686 12.1036 8.61867 14.3274 7.98019Z" fill="#FFD400"/>
                            </g>
                            <g filter="url(#filter1_di_1_145)">
                                <path d="M7.80455 23.4313C4.84951 23.4313 2.45398 21.0358 2.45398 18.0808C2.45398 15.1257 4.84951 12.7302 7.80455 12.7302C8.4453 12.7302 9.05974 12.8428 9.62915 13.0493C10.7526 10.3014 13.4526 8.36523 16.6048 8.36523C20.7652 8.36523 24.1379 11.7379 24.1379 15.8983C24.1379 16.0816 24.1313 16.2633 24.1185 16.4433C25.3766 17.0226 26.25 18.2945 26.25 19.7704C26.25 21.7923 24.6109 23.4313 22.589 23.4313H7.80455Z" fill="white"/>
                            </g>
                        </g>    
                        <defs>
                            <filter id="filter0_d_1_145" x="-1.48077" y="1.5649" width="21.7116" height="17.9064" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                <feOffset dx="1.07692" dy="2.15385"/>
                                <feGaussianBlur stdDeviation="2.15385"/>
                                <feComposite in2="hardAlpha" operator="out"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0.85098 0 0 0 0 0.85098 0 0 0 0 0.85098 0 0 0 1 0"/>
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1_145"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1_145" result="shape"/>
                            </filter>
                            <filter id="filter1_di_1_145" x="0.953979" y="7.36523" width="27.796" height="19.0659" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                <feOffset dx="0.5" dy="1"/>
                                <feGaussianBlur stdDeviation="1"/>
                                <feComposite in2="hardAlpha" operator="out"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 1 0"/>
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1_145"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1_145" result="shape"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                                <feOffset dx="0.5" dy="1"/>
                                <feGaussianBlur stdDeviation="2"/>
                                <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0.5 0"/>
                                <feBlend mode="normal" in2="shape" result="effect2_innerShadow_1_145"/>
                            </filter>
                            <clipPath id="clip0_1_145">
                                <rect width="28" height="28" fill="white"/>
                            </clipPath> 
                        </defs> 
                    </svg>
                <span>{{ $row[1] }}</span>
            </div>
        @endforeach
    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-2 gap-3 mt-6">

        <!-- UV Index -->
        <div class="bg-white shadow rounded-2xl p-3 flex flex-row items-center justify-between">
            <div>
                <p class="text-xs font-semibold">UV Index</p>
                <p class="text-4xl font-bold text-green-500 text-center">3</p>
            </div>
            <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M15.6152 33.125V31.25C15.6152 23.3109 22.0512 16.875 29.9903 16.875C37.9293 16.875 44.3653 23.3109 44.3653 31.25V33.125H15.6152Z" fill="url(#paint0_linear_702_746)"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M27.4897 8.75C27.4897 7.3693 28.609 6.25 29.9897 6.25H30.0122C31.393 6.25 32.5122 7.3693 32.5122 8.75C32.5122 10.1307 31.393 11.25 30.0122 11.25H29.9897C28.609 11.25 27.4897 10.1307 27.4897 8.75Z" fill="url(#paint1_linear_702_746)"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M44.14 13.5638C45.1165 12.5875 46.6993 12.5875 47.6758 13.5638L47.6915 13.5797C48.6678 14.556 48.6678 16.1389 47.6915 17.1152C46.7153 18.0915 45.1323 18.0915 44.156 17.1152L44.14 17.0993C43.1638 16.123 43.1638 14.5401 44.14 13.5638Z" fill="url(#paint2_linear_702_746)"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M12.3139 17.1171C11.3376 16.1408 11.3376 14.5579 12.3139 13.5816L12.3298 13.5657C13.3061 12.5894 14.889 12.5894 15.8653 13.5657C16.8416 14.542 16.8416 16.125 15.8653 17.1013L15.8494 17.1171C14.8731 18.0935 13.2902 18.0935 12.3139 17.1171Z" fill="url(#paint3_linear_702_746)"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M52.5 28.7397C53.8807 28.7397 55 29.859 55 31.2397V31.2622C55 32.643 53.8807 33.7622 52.5 33.7622C51.1193 33.7622 50 32.643 50 31.2622V31.2397C50 29.859 51.1193 28.7397 52.5 28.7397Z" fill="url(#paint4_linear_702_746)"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.5 28.7397C8.8807 28.7397 10 29.859 10 31.2397V31.2622C10 32.643 8.8807 33.7622 7.5 33.7622C6.1193 33.7622 5 32.643 5 31.2622V31.2397C5 29.859 6.1193 28.7397 7.5 28.7397Z" fill="url(#paint5_linear_702_746)"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M17.4902 48.75V38.75H12.4902V51.25C12.4902 52.6307 13.6095 53.75 14.9902 53.75H27.4903V38.75H22.4902V48.75H17.4902Z" fill="url(#paint6_linear_702_746)"/>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M38.7402 47.6433L42.6689 37.8213L47.3114 39.6783L41.6827 53.7498H35.7977L30.1689 39.6783L34.8114 37.8213L38.7402 47.6433Z" fill="url(#paint7_linear_702_746)"/>
                <defs>
                    <linearGradient id="paint0_linear_702_746" x1="5.00001" y1="6.25" x2="44.255" y2="51.2575" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                    <linearGradient id="paint1_linear_702_746" x1="5" y1="6.25" x2="44.255" y2="51.2575" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                    <linearGradient id="paint2_linear_702_746" x1="5.00004" y1="6.24986" x2="44.255" y2="51.2573" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                    <linearGradient id="paint3_linear_702_746" x1="4.99997" y1="6.24992" x2="44.255" y2="51.2574" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                    <linearGradient id="paint4_linear_702_746" x1="5" y1="6.25" x2="44.255" y2="51.2575" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                    <linearGradient id="paint5_linear_702_746" x1="5" y1="6.25" x2="44.255" y2="51.2575" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                    <linearGradient id="paint6_linear_702_746" x1="5.00001" y1="6.25" x2="44.255" y2="51.2575" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                    <linearGradient id="paint7_linear_702_746" x1="4.99994" y1="6.24979" x2="44.2549" y2="51.2573" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4285F4"/>
                        <stop offset="1" stop-color="#EA4335"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>

        <!-- Humidity -->
        <div class="bg-white shadow rounded-2xl p-3 flex flex-row items-center justify-between">
            <div>
                <p class="text-xs font-semibold">Kelembapan</p>
                <p class="text-3xl font-bold text-center">75%</p>
            </div>
            <svg width="48" height="48" viewBox="0 0 45 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_693_714)">
                    <g filter="url(#filter0_d_693_714)">
                        <path d="M21.8572 39.8573C17.9385 39.8573 14.6013 38.4491 11.8458 35.6328C9.09034 32.8165 7.71318 29.3879 7.71436 25.3471C7.71436 23.4185 8.07559 21.5744 8.79805 19.8148C9.52052 18.0552 10.5441 16.5014 11.8688 15.1532L19.3822 7.48483C19.7358 7.1481 20.1265 6.88789 20.5543 6.70422C20.9821 6.52055 21.4164 6.42871 21.8572 6.42871C22.298 6.42871 22.7329 6.52055 23.1619 6.70422C23.5909 6.88789 23.981 7.1481 24.3322 7.48483L31.8456 15.1532C33.1715 16.5001 34.1957 18.054 34.9181 19.8148C35.6406 21.5756 36.0012 23.4197 36.0001 25.3471C36.0001 29.3879 34.6229 32.8165 31.8686 35.6328C29.1143 38.4491 25.7771 39.8573 21.8572 39.8573Z" fill="#3493FF"/>
                    </g>
                    <path d="M16.1632 19.9744C16.653 19.5152 17.3519 19.2856 18.2601 19.2856C19.1683 19.2856 19.8621 19.5152 20.3417 19.9744C20.8315 20.4234 21.0764 21.0561 21.0764 21.8724V23.0969C21.0764 23.8928 20.8315 24.5152 20.3417 24.9642C19.8519 25.4132 19.1581 25.6377 18.2601 25.6377C17.3417 25.6377 16.6428 25.4132 16.1632 24.9642C15.6836 24.5152 15.4387 23.8928 15.4285 23.0969V21.8724C15.4285 21.0561 15.6734 20.4234 16.1632 19.9744ZM27.0611 19.7295C27.0801 19.7983 27.0817 19.8707 27.0657 19.9401C27.0496 20.0096 27.0165 20.074 26.9693 20.1275L18.857 31.3469C18.7462 31.5185 18.6001 31.6646 18.4285 31.7754C18.2017 31.8504 17.9628 31.8816 17.7244 31.8673H17.0509C16.8519 31.8673 16.7295 31.8061 16.6683 31.6989C16.6455 31.6245 16.6435 31.5453 16.6624 31.4698C16.6812 31.3942 16.7203 31.3253 16.7754 31.2703L24.8876 20.051C24.9803 19.8796 25.1179 19.7367 25.2856 19.6377C25.5039 19.5729 25.7318 19.547 25.9591 19.5612H26.7091C26.8928 19.5612 27.0152 19.6224 27.0611 19.7295ZM18.2601 20.8928C17.4744 20.8928 17.0815 21.2499 17.0815 21.9642V22.9897C17.0815 23.704 17.4744 24.0612 18.2601 24.0612C19.0458 24.0612 19.4387 23.704 19.4387 22.9897V21.9489C19.4387 21.2448 19.0458 20.8928 18.2601 20.8928ZM23.3723 26.4642C23.8519 26.005 24.5509 25.7754 25.4693 25.7754C26.3877 25.7754 27.0815 26.005 27.5509 26.4642C28.0407 26.9234 28.2856 27.5561 28.2856 28.3622V29.5867C28.2856 30.3826 28.0407 31.005 27.5509 31.454C27.0611 31.903 26.3621 32.1326 25.454 32.1428C24.5458 32.1428 23.8519 31.9183 23.3723 31.4693C22.8928 31.0203 22.6479 30.3928 22.6377 29.5867V28.3622C22.6377 27.5458 22.8825 26.9132 23.3723 26.4642ZM25.454 27.3979C24.6785 27.3979 24.2907 27.755 24.2907 28.4693V29.4795C24.2907 30.1938 24.6785 30.551 25.454 30.551C26.2295 30.551 26.6223 30.1938 26.6325 29.4795V28.454C26.6325 27.7499 26.2397 27.3979 25.454 27.3979Z" fill="white"/>
                </g>
                <defs>
                    <filter id="filter0_d_693_714" x="3.71436" y="6.42871" width="36.2856" height="41.4287" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dy="4"/>
                        <feGaussianBlur stdDeviation="2"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_693_714"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_693_714" result="shape"/>
                    </filter>
                    <clipPath id="clip0_693_714">
                        <rect width="45" height="45" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </div>

        <!-- Wind -->
        <div class="bg-white shadow rounded-2xl p-3 flex flex-row items-center justify-between">
            <div>
                <p class="text-xs font-semibold">Kec. Angin</p>
                <div class="flex flex-row items-center px-2">
                    <p class="text-4xl font-bold text-center">3</p>
                    <div class="flex flex-col items-center">
                        <span class="text-xs">km/</span>
                        <span class="text-xs">jam</span>
                    </div>
                </div>
            </div>
            <svg width="48" height="48" viewBox="0 0 46 47" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g filter="url(#filter0_d_693_715)">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.75 9.625C12.75 8.50012 13.0836 7.4005 13.7085 6.4652C14.3335 5.52989 15.2217 4.80091 16.261 4.37044C17.3002 3.93996 18.4438 3.82733 19.5471 4.04679C20.6503 4.26624 21.6638 4.80792 22.4592 5.60333C23.2546 6.39874 23.7963 7.41216 24.0157 8.51543C24.2352 9.61869 24.1225 10.7623 23.6921 11.8015C23.2616 12.8408 22.5326 13.729 21.5973 14.354C20.662 14.9789 19.5624 15.3125 18.4375 15.3125H7.0625C6.7144 15.3125 6.38056 15.1742 6.13442 14.9281C5.88828 14.6819 5.75 14.3481 5.75 14C5.75 13.6519 5.88828 13.3181 6.13442 13.0719C6.38056 12.8258 6.7144 12.6875 7.0625 12.6875H18.4375C19.0432 12.6875 19.6353 12.5079 20.1389 12.1714C20.6426 11.8349 21.0351 11.3566 21.2669 10.797C21.4987 10.2374 21.5593 9.6216 21.4412 9.02754C21.323 8.43347 21.0313 7.88779 20.603 7.45949C20.1747 7.03119 19.629 6.73952 19.035 6.62135C18.4409 6.50318 17.8251 6.56383 17.2655 6.79562C16.7059 7.02742 16.2276 7.41994 15.8911 7.92357C15.5546 8.42719 15.375 9.0193 15.375 9.625V10.2498C15.375 10.5978 15.2367 10.9317 14.9906 11.1778C14.7444 11.424 14.4106 11.5623 14.0625 11.5623C13.7144 11.5623 13.3806 11.424 13.1344 11.1778C12.8883 10.9317 12.75 10.5978 12.75 10.2498V9.625Z" fill="#3493FF"/>
                </g>
                <g opacity="0.4" filter="url(#filter1_d_693_715)">
                    <path d="M7.5 24.5C7.5 24.1519 7.63828 23.8181 7.88442 23.5719C8.13056 23.3258 8.4644 23.1875 8.8125 23.1875H34.1875C35.6585 23.1875 37.0965 23.6237 38.3196 24.4409C39.5426 25.2582 40.4959 26.4198 41.0589 27.7788C41.6218 29.1378 41.7691 30.6333 41.4821 32.076C41.1951 33.5187 40.4868 34.844 39.4466 35.8841C38.4065 36.9243 37.0812 37.6326 35.6385 37.9196C34.1958 38.2066 32.7003 38.0593 31.3413 37.4964C29.9823 36.9334 28.8207 35.9801 28.0034 34.7571C27.1862 33.534 26.75 32.096 26.75 30.625V29.75C26.75 29.4019 26.8883 29.0681 27.1344 28.8219C27.3806 28.5758 27.7144 28.4375 28.0625 28.4375C28.4106 28.4375 28.7444 28.5758 28.9906 28.8219C29.2367 29.0681 29.375 29.4019 29.375 29.75V30.625C29.375 31.5768 29.6572 32.5073 30.1861 33.2987C30.7149 34.0901 31.4665 34.7069 32.3458 35.0712C33.2252 35.4354 34.1928 35.5307 35.1264 35.345C36.0599 35.1593 36.9174 34.701 37.5905 34.028C38.2635 33.3549 38.7218 32.4974 38.9075 31.5639C39.0932 30.6303 38.9979 29.6627 38.6337 28.7833C38.2694 27.904 37.6526 27.1524 36.8612 26.6236C36.0698 26.0947 35.1393 25.8125 34.1875 25.8125H8.8125C8.4644 25.8125 8.13056 25.6742 7.88442 25.4281C7.63828 25.1819 7.5 24.8481 7.5 24.5Z" fill="#3493FF"/>
                </g>
                <g opacity="0.7" filter="url(#filter2_d_693_715)">
                    <path d="M26.75 13.125C26.75 11.654 27.1862 10.216 28.0034 8.99295C28.8207 7.76986 29.9823 6.81658 31.3413 6.25365C32.7003 5.69072 34.1958 5.54344 35.6385 5.83041C37.0812 6.11739 38.4065 6.82574 39.4466 7.8659C40.4868 8.90605 41.1951 10.2313 41.4821 11.674C41.7691 13.1168 41.6218 14.6122 41.0589 15.9712C40.4959 17.3302 39.5426 18.4918 38.3196 19.3091C37.0965 20.1263 35.6585 20.5625 34.1875 20.5625H5.3125C4.9644 20.5625 4.63056 20.4242 4.38442 20.1781C4.13828 19.9319 4 19.5981 4 19.25C4 18.9019 4.13828 18.5681 4.38442 18.3219C4.63056 18.0758 4.9644 17.9375 5.3125 17.9375H34.1875C35.1393 17.9375 36.0698 17.6553 36.8612 17.1265C37.6526 16.5976 38.2694 15.846 38.6337 14.9667C38.9979 14.0873 39.0932 13.1197 38.9075 12.1861C38.7218 11.2526 38.2635 10.3951 37.5905 9.72205C36.9174 9.04901 36.0599 8.59067 35.1264 8.40497C34.1928 8.21928 33.2252 8.31459 32.3458 8.67883C31.4665 9.04308 30.7149 9.65991 30.1861 10.4513C29.6572 11.2427 29.375 12.1732 29.375 13.125V14C29.375 14.3481 29.2367 14.6819 28.9906 14.9281C28.7444 15.1742 28.4106 15.3125 28.0625 15.3125C27.7144 15.3125 27.3806 15.1742 27.1344 14.9281C26.8883 14.6819 26.75 14.3481 26.75 14V13.125Z" fill="#3493FF"/>
                </g>
                <defs>
                    <filter id="filter0_d_693_715" x="1.75" y="3.9375" width="26.375" height="19.375" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dy="4"/>
                        <feGaussianBlur stdDeviation="2"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_693_715"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_693_715" result="shape"/>
                    </filter>
                    <filter id="filter1_d_693_715" x="3.5" y="23.1875" width="42.125" height="22.875" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dy="4"/>
                        <feGaussianBlur stdDeviation="2"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_693_715"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_693_715" result="shape"/>
                    </filter>
                    <filter id="filter2_d_693_715" x="0" y="5.6875" width="45.625" height="22.875" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dy="4"/>
                        <feGaussianBlur stdDeviation="2"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_693_715"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_693_715" result="shape"/>
                    </filter>
                </defs>
            </svg>
        </div>

        <!-- Rainfall -->
        <div class="bg-white shadow rounded-2xl p-3 flex flex-row items-center justify-between">
            <div>
                <p class="text-xs font-semibold">Curah Hujan</p>
                <p class="text-4xl font-bold text-center">4</p>
            </div>
            <svg width="45" height="45" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_17_455)">
                    <g filter="url(#filter0_di_17_455)">
                        <path d="M7.25888 17.9181C4.21641 17.9181 1.75 15.4517 1.75 12.4092C1.75 9.36674 4.21641 6.90033 7.25888 6.90033C7.91858 6.90033 8.55119 7.01629 9.13746 7.22894C10.2941 4.39968 13.074 2.40625 16.3195 2.40625C20.603 2.40625 24.0754 5.87869 24.0754 10.1622C24.0754 10.3509 24.0687 10.538 24.0555 10.7233C25.3508 11.3197 26.25 12.6293 26.25 14.1489C26.25 16.2305 24.5625 17.9181 22.4808 17.9181H7.25888Z" fill="white"/>
                    </g>
                    <g filter="url(#filter1_d_17_455)">
                        <path d="M20.3338 20.9363L19.5814 19.3677L18.829 20.9364C18.7543 21.0671 18.7116 21.219 18.7116 21.3812C18.7116 21.8704 19.101 22.2671 19.5814 22.2671C20.0618 22.2671 20.4512 21.8704 20.4512 21.3812C20.4512 21.219 20.4085 21.067 20.3338 20.9363Z" fill="#64D2FF"/>
                        <path d="M17.7244 24.1257L16.9719 22.557L16.2196 24.1256C16.1449 24.2563 16.1021 24.4083 16.1021 24.5705C16.1021 25.0598 16.4915 25.4564 16.9719 25.4564C17.4523 25.4564 17.8417 25.0598 17.8417 24.5705C17.8417 24.4084 17.799 24.2564 17.7244 24.1257Z" fill="#64D2FF"/>
                        <path d="M15.1149 20.9364L14.3625 19.3677L13.6101 20.9363C13.5354 21.067 13.4926 21.219 13.4926 21.3812C13.4926 21.8704 13.8821 22.2671 14.3625 22.2671C14.8428 22.2671 15.2323 21.8704 15.2323 21.3812C15.2323 21.219 15.1895 21.0671 15.1149 20.9364Z" fill="#64D2FF"/>
                        <path d="M12.6503 24.1256L11.898 22.557L11.1455 24.1257C11.0709 24.2564 11.0281 24.4084 11.0281 24.5705C11.0281 25.0598 11.4176 25.4564 11.898 25.4564C12.3784 25.4564 12.7678 25.0598 12.7678 24.5705C12.7678 24.4083 12.725 24.2564 12.6503 24.1256Z" fill="#64D2FF"/>
                        <path d="M10.0409 20.9364L9.2885 19.3677L8.53613 20.9363C8.46144 21.067 8.41867 21.219 8.41867 21.3812C8.41867 21.8704 8.8081 22.2671 9.28849 22.2671C9.76888 22.2671 10.1583 21.8704 10.1583 21.3812C10.1583 21.219 10.1156 21.0671 10.0409 20.9364Z" fill="#64D2FF"/>
                        <path d="M7.43142 24.1257L6.67903 22.557L5.92664 24.1257C5.85197 24.2564 5.8092 24.4084 5.8092 24.5705C5.8092 25.0598 6.19864 25.4564 6.67903 25.4564C7.15942 25.4564 7.54885 25.0598 7.54885 24.5705C7.54885 24.4084 7.50608 24.2564 7.43142 24.1257Z" fill="#64D2FF"/>
                    </g>
                </g>
                <defs>
                    <filter id="filter0_di_17_455" x="0.05" y="1.10625" width="28.5" height="19.5117" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dx="0.3" dy="0.7"/>
                        <feGaussianBlur stdDeviation="1"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 0 0.266667 0 0 0 1 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_17_455"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_17_455" result="shape"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dx="0.5" dy="1"/>
                        <feGaussianBlur stdDeviation="1.5"/>
                        <feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0.5 0"/>
                        <feBlend mode="normal" in2="shape" result="effect2_innerShadow_17_455"/>
                    </filter>
                    <filter id="filter1_d_17_455" x="4.9092" y="18.8677" width="16.642" height="8.08887" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                        <feOffset dx="0.1" dy="0.5"/>
                        <feGaussianBlur stdDeviation="0.5"/>
                        <feComposite in2="hardAlpha" operator="out"/>
                        <feColorMatrix type="matrix" values="0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 0 0.592157 0 0 0 1 0"/>
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_17_455"/>
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_17_455" result="shape"/>
                    </filter>
                    <clipPath id="clip0_17_455">
                        <rect width="28" height="28" fill="white"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
    </div>
</div>
@endsection