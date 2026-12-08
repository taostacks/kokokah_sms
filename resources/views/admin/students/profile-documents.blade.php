@extends('layouts.admin', ['active' => 'student'])

@section('title', 'Student Profile - Documents')
@section('page-title', 'Welcome to Kokokah')

@section('content')
    <div class="p-4 md:p-8">
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-primary mb-1  font-fredoka">Student Management</h2>
            <p class="text-sm text-primary font-quicksand">Manage student information and enrollment</p>
        </div>

        <!-- Back Button -->
        <div class="mb-6 text-sm sm:text-base flex items-center gap-1 font-sitka">
            <a href="{{ route('admin.students.management') }}" class="flex  items-center text-black hover:text-black100">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Student
            </a>
            <span class="text-primary/20">/</span>
            <span class="text-primary/20">Emmanuel Sanusi Lamido</span>
        </div>

        <!-- Student Info Card -->
        <div class="bg-white rounded-lg border-2 border-orange-400 p-6 mb-6">
            <div class="flex flex-col sm:flex-row gap-3 items-start justify-between">
                <div class="flex items-start space-x-4">
                    <div
                        class="w-20 h-20 shrink-0 bg-primary rounded-full flex items-center justify-center text-white text-2xl font-bold">

                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-primary mb-1 font-fredoka">Samuel Musa Ali</h3>
                        <p class="text-sm text-primary mb-2 font-quicksand">Jss 1 - Senior Secondary School 1-A</p>
                        <button class="text-primary hover:text-teal-800 text-sm flex items-center">
                            <i class="fa-regular fa-circle-user" style="color: "#004a53"></i>
                        </button>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div
                            class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                        </div>
                        <span class="ml-3 text-sm  text-gray-700">Active</span>
                    </label>
                    <button
                        class="px-6 py-2 bg-accent text-black font-poppins rounded-lg hover:bg-accent-hover transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Edit
                    </button>
                </div>
            </div>

            <!-- Student Details Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-6 mt-6">
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">First Name</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Samuel</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Last Name</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Ali</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Other Name</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Musa</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Gender</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Male</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Date of Birth</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">08/02/2010</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-6 mt-4">
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Country</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Nigeria</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">State of Origin</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Sokoto</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">LGA</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Gwadabawa</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Weight (kg)</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">70kg</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Height (cm)</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">1000cm</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-6 mt-4">
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Phone Number</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">+234810 000 0000</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Email Address</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">myemail@gmail.com</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Home Address</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">Lagos, Nigeria</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Blood Group</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">O -</p>
                </div>
                <div>
                    <p class="text-sm sm:text-base  text-primary mb-1 font-semibold font-sitka ">Genotype</p>
                    <p class="text-xs sm:text-sm font-sitka text-primary">AA</p>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex flex-col gap-4 md:flex-row justify-between mb-6 ">
            <div class="border-b border-black/15 overflow-x-auto" style="scrollbar-width: none; -ms-overflow-style: none;">
                <nav class="flex space-x-8 min-w-120">

                    <a href="#" data-id="fees"
                        class="tab-link text-black py-4 px-1 border-b-2 border-orange-400 font-sitka text-sm">
                        Fees
                    </a>

                    <a href="#" data-id="payment-history"
                        class="tab-link text-primary py-4 px-1 border-b-2 border-transparent font-sitka text-sm">
                        Payment History
                    </a>

                    <a href="#" data-id="academic-timeline"
                        class="tab-link text-primary py-4 px-1 border-b-2 border-transparent font-sitka text-sm">
                        Academic Timeline
                    </a>

                    <a href="#" data-id="documents"
                        class="tab-link text-primary py-4 px-1 border-b-2 border-transparent font-sitka text-sm">
                        Documents
                    </a>

                </nav>
            </div>
            <div id="fees"  class="tab-content border-[1.5px] border-primary rounded-xl relative px-4 py-2 w-full max-w-50">
                <label class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">Select
                    Session</label>
                <select class="w-full outline-none text-primary text-sm">
                    <option>Active</option>
                    <option>2024/2025</option>
                    <option>2023/2024</option>
                </select>
            </div>
        </div>

        <!-- Empty State -->
        <div id="fees" class="tab-content">
    <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 2xl:grid-cols-6 gap-6 mb-6">
        <!-- Expected Revenue -->
        <div class="bg-white rounded-lg border border-gray-200 border-t-8 border-t-blue150 overflow-hidden">
            <div class="p-4 flex flex-col gap-3">
               <p class="text-3xl font-semibold text-primary font-sitka">N100,247</p>
                <p class="text-xs text-primary font-poppins">Student Bill</p>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 border-t-8 border-t-red50 overflow-hidden">
            <div class="p-4 flex flex-col gap-3">
               <p class="text-3xl font-semibold text-primary font-sitka">N100,247</p>
                <p class="text-xs text-primary font-poppins">Discount</p>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 border-t-8 border-t-green700 overflow-hidden">
            <div class="p-4 flex flex-col gap-3">
               <p class="text-3xl font-semibold text-primary font-sitka">N100,247</p>
                <p class="text-xs text-primary font-poppins">Amount Expected</p>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 border-t-8 border-t-gray300 overflow-hidden">
            <div class="p-4 flex flex-col gap-3">
               <p class="text-3xl font-semibold text-primary font-sitka">N100,247</p>
                <p class="text-xs text-primary font-poppins">Amount Paid</p>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 border-t-8 border-t-red50 overflow-hidden">
            <div class="p-4 flex flex-col gap-3">
               <p class="text-3xl font-semibold text-primary font-sitka">N100,247</p>
                <p class="text-xs text-primary font-poppins">Balance</p>
            </div>
        </div>

    </div>
</div>

<div id="payment-history" class="tab-content hidden">
            <div class="flex items-center gap-5 mb-7">
                <div class="border-[1.5px] border-primary rounded-xl relative px-4 py-4 w-60">
                    <label
                        class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">Select Session</label>
                    <select class="w-full outline-none text-primary text-sm">
                        <option>Term</option>
                        <option selected>2025/2026 First Term</option>
                    </select>
                </div>
                <div class="border-[1.5px] border-primary rounded-xl relative px-4 py-4 w-60">
                    <label
                        class="text-sm font-medium text-primary bg-superadmin-bg px-1 py-0.5 absolute left-5 -top-3">Select Term</label>
                    <select class="w-full outline-none text-primary text-sm">
                        <option>Term</option>
                        <option selected>2025/2026 First Term</option>
                    </select>
                </div>
            </div>
            <!-- Payment History Table -->
            <div class="bg-white rounded-lg  shadow-lg overflow-hidden">
                <div class="overflow-x-auto" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <table class="w-full">
                        <thead class=" border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-sitka text-black font-semibold tracking-wider">
                                    Date</th>
                                <th class="px-6 py-4 text-left text-xs font-sitka text-black font-semibold tracking-wider">
                                    Item</th>
                                <th class="px-6 py-4 text-left text-xs font-sitka text-black font-semibold tracking-wider">
                                    Amount</th>
                                <th class="px-6 py-4 text-left text-xs font-sitka text-black font-semibold tracking-wider">
                                    Method</th>
                                <th class="px-6 py-4 text-left text-xs font-sitka text-black font-semibold tracking-wider">
                                    Status</th>
                                <th class="px-6 py-4 text-left text-xs font-sitka text-black font-semibold tracking-wider">
                                    Receipt</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @for ($i = 1; $i <= 10; $i++)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-primary font-sitka">08 Nov</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-primary font-sitka">PTA Fee</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-primary font-sitka">₦5,000</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-primary font-sitka">Card</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm text-primary font-sitka">Successful</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <button
                                            class="px-4 py-2 border border-primary text-primary font-sitka rounded-lg hover:bg-primary hover:text-white text-sm">
                                            Download
                                        </button>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>

</div>

<div id="academic-timeline" class="tab-content hidden">
    <h2>Academic Timeline</h2>
    <!-- Academic timeline content -->
</div>

<div id="documents" class="tab-content hidden">
    <div class="flex flex-col py-15 items-center gap-4">
        <h3 class="text-primary text-3xl font-fredoka font-semibold">There are currently no documents.</h3>
        <button class="text-primary font-sitka text-sm w-60 py-3 rounded-md font-medium bg-accent hover:bg-accent-hover transition-all">Upload Document</button>
    </div>
</div>
    </div>
    <script>
        const tabs = document.querySelectorAll('.tab-link');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();

                // Get the selected tab's data-id
                const targetId = this.dataset.id;

                // Hide all containers
                contents.forEach(content => {
                    content.classList.add('hidden');
                });

                // Remove active styling from all tabs
                tabs.forEach(item => {
                    item.classList.remove('border-orange-400', 'text-black');
                    item.classList.add('border-transparent', 'text-primary');
                });

                // Show the selected container
                document.getElementById(targetId).classList.remove('hidden');

                // Add active styling to selected tab
                this.classList.remove('border-transparent', 'text-primary');
                this.classList.add('border-orange-400', 'text-black');
            });
        });
    </script>
@endsection
