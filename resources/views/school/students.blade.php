@extends('layouts.school', ['active' => 'student'])

@section('title', 'Student Management')

@section('content')
<div class="p-8 space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-primary" style="font-family: 'Fredoka One', cursive;">Student Management</h2>
            <p class="text-sm text-primary mt-1">Manage student information and enrollment</p>
        </div>
        <div class="flex items-center space-x-3">
            <button class="px-4 py-2 border border-primary/20 rounded-lg text-sm font-medium text-primary bg-white hover:bg-gray-50">
                Export as
            </button>
            <div class="flex ">
            <button class="px-4 py-2 border border-primary rounded-l-lg text-sm font-medium text-primary bg-white hover:bg-green900/20 hover:text-black">
                Bulk Upload Student
            </button>
            <button class="px-4 py-2 bg-accent text-gray-900 rounded-r-lg text-sm font-medium hover:bg-accent/60 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Student
            </button>
            </div>
        </div>
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-1 sm:grid-cols-2 2xl:grid-cols-3">
    <div class="border-t-8 border-accentGreen shadow-xl  rounded-3xl py-4 sm:py-7 px-4 sm:px-6 flex flex-col gap-8 justify-center">
                <h3 class="text-sm font-fredoka text-primary">Total Students</h3>
                <div class="flex items-center justify-between">

                    <!-- Left Big Number -->
                    <p class="text-h5 font-bold text-primary font-fredoka">1,247</p>

                    <!-- Chart Section -->
                    <div class="flex flex-col items-center gap-6">

                        <!-- Donut Chart -->
                        <div class="relative w-16 h-16 rounded-full donut-chart flex items-center justify-center">
                            <div class="w-14 h-14 bg-white rounded-full shadow-inner flex items-center justify-center">
                                <span class="text-base font-bold text-primary font-sitka">100</span>
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="flex flex-col items-start gap-1 text-xs font-semibold text-primary">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 bg-primary rounded-sm"></span>
                                MALE (50%)
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 bg-secondary rounded-sm"></span>
                                FEMALE (50%)
                            </div>
                        </div>

                    </div>
                </div>
                <span class="text-sm font-medium text-green-600">+2% this month</span>


            </div>
            </div>

    <!-- Filters -->
    <div class="flex items-center gap-4">

        <div class="border-[1.5px] border-primary rounded-xl relative px-4 py-4 mt-3 flex-1">
            <label class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">School Session</label>
            <select class="w-full outline-none text-primary text-sm">
                <option>2025-2026</option>
            </select>
        </div>
        <div class="border-[1.5px] border-primary rounded-xl relative px-4 py-4 mt-3 flex-1">
            <label class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">Term</label>
            <select class="w-full outline-none text-primary text-sm">
                <option>First Term</option>
            </select>
        </div>
        <div class="border-[1.5px] border-primary rounded-xl relative px-4 py-4 mt-3 flex-1">
            <label class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">Select class section</label>
            <select class="w-full outline-none text-primary text-sm">
                <option>First Term</option>
            </select>
        </div>
        <div class="border-[1.5px] border-primary rounded-xl relative px-4 py-4 mt-3 flex-1">
            <label class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">Select class level</label>
            <select class="w-full outline-none text-primary text-sm">
                <option>First Term</option>
            </select>
        </div>
        <div class="border-[1.5px] border-primary rounded-xl relative px-4 py-4 mt-3 flex-1">
            <label class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">Select status</label>
            <select class="w-full outline-none text-primary text-sm">
                <option>First Term</option>
            </select>
        </div>
    </div>

    <!-- Search -->
    <div class="flex-1 relative bg-purple400 rounded-full shadow py-1">
                <input type="text" placeholder="Search for classes" class="w-full pl-10 pr-4 py-2 text-sm text-search">
                <svg class="w-5 h-5 text-search absolute left-3 top-2.5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

    <!-- Student Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @for ($i = 0; $i < 8; $i++)
        <div class="bg-white rounded-lg border-5 border-orange50 p-4 relative">
            <!-- Active Badge -->
            <div class="absolute top-4 left-4">
                <span class="px-3 py-1 bg-green300 text-black font-poppins text-xs font-medium rounded">Active</span>
            </div>

            <!-- Menu Button -->
            <div class="absolute top-4 right-4">
                <button class="text-black hover:text-black200">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                    </svg>
                </button>
            </div>

            <div class="mt-8">
                <h3 class="text-base font-bold text-primary font-sitka">Emmanuel Sanusi Lanido</h3>
                <p class="text-sm text-primary mt-1">Jss 1 - 1A</p>

                <div class="mt-4 space-y-2">
                    <div class="flex items-center text-sm text-primary">
                        <span class="font-medium">Parent/Guardian:</span>
                        <span class="ml-2">Rose Akinola</span>
                    </div>
                    <div class="flex items-center text-sm text-primary">
                        <span class="font-medium">Fees Paid</span>
                    </div>
                    <div class="flex items-center text-sm text-primary">
                        <span class="font-medium">Attendance:</span>
                        <span class="ml-2">95%</span>
                    </div>
                    <div class="flex items-center text-sm text-primary">
                        <span class="font-medium">Enrollment:</span>
                        <span class="ml-2">11/1/2025</span>
                    </div>
                </div>
            </div>
        </div>
        @endfor
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between mt-6 font-inter">
        <button class="px-4 py-2 border border-grey600 rounded-lg text-xs font-medium text-black bg-white hover:bg-gray-50">
            Previous
        </button>
        <div class="text-sm text-pageColor font-inter">
            Page <span class="font-medium">1</span> of <span class="font-medium">12</span>
        </div>
        <button class="px-4 py-2 border border-grey600 rounded-lg text-xs font-medium text-black bg-white hover:bg-gray-50">
            Next
        </button>
    </div>
</div>
@endsection

