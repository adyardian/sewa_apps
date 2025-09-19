<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{asset('output.css')}}" rel="stylesheet" />
    <link href="{{asset('main.css')}}" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap"
		rel="stylesheet" />
</head>

<body>
	<main class="max-w-[640px] mx-auto min-h-screen flex flex-col relative has-[#Bottom-nav]:pb-[144px]">
		<div id="Top-navbar" class="flex items-center justify-between px-5 pt-5 absolute top-0 z-10 w-full">
			<a href="{{url()->previous()}}">
				<div class="size-[44px] flex shrink-0">
					<img src="{{asset('assets/images/icons/arrow-left.svg')}}" alt="icon" />
				</div>
			</a>
			<p class="text-lg leading-[27px] font-semibold">Details</p>
			<button class="size-[44px] flex shrink-0">
				<img src="{{asset('assets/images/icons/more.svg')}}" alt="icon" />
			</button>
		</div>
		<section id="Thumbnail" class="flex relative h-[370px] pt-[94px] pb-[66px] bg-[#F6F6F6]">
			<!-- Main Thumbnail -->
			<div class="w-full h-[210px] flex items-center justify-center flex-shrink-0">
				<img id="mainThumbnail" src="{{Storage::url($product->thumbnail)}}" alt="Thumbnail"
					class="size-full object-contain transition-opacity duration-500 ease-in-out" />
			</div>
			<!-- Selection Thumbnails -->
			<div class="flex gap-4 absolute -bottom-[35px] w-full items-center justify-center">
				<button
					class="thumbnail-button size-[70px] flex p-[15px_20px] rounded-full overflow-hidden bg-white flex-shrink-0 th-active">
					<img src="{{Storage::url($product->thumbnail)}}" alt="Thumbnail" class="size-full" />
				</button>

                @forelse($product->photos as $photo)
				<button
					class="thumbnail-button size-[70px] flex p-[15px_20px] rounded-full overflow-hidden bg-white flex-shrink-0 th-inactive">
					<img src="{{Storage::url($photo->photo)}}" alt="Thumbnail"
						class="size-full" />
				</button>
                @empty
                @endforelse
			</div>
		</section>
		
		<section id="Details" class="flex flex-col mt-[65px] px-5 w-full gap-5">
			<div id="Heading" class="flex items-center justify-between">
				<div class="flex flex-col gap-1">
					<h1 class="text-[22px] leading-[33px] font-bold">{{$product->name}}</h1>
					<p class="text-[#6E6E70]">{{$product->category->name}}</p>
				</div>
				<div class="flex">
					<div class="size-5 flex shrink-0">
						<img src="{{asset('assets/images/icons/Star.svg')}}" alt="icon" class="size-full" />
					</div>
					<p class="font-semibold">4/5 <span class="font-normal text-[#6E6E70]">(777)</span></p>
				</div>
			</div>
			<div id="About" class="flex flex-col gap-1">
				<h2 class="font-semibold">About</h2>
				<p class="leading-[30px]">
                    {{$product->about}}
                </p>
			</div>
			
			<div id="Benefits" class="flex flex-col gap-3">
				<h2 class="font-semibold">Status</h2>
				<div id="Menus" class="flex flex-col gap-4">
					<div class="tabs-contents">
						<div id="" class="tabcontent flex flex-col gap-4">
							<label
								class="relative w-full rounded-2xl p-[18px_14px] border border-[#EDEEF0] transition-all duration-300 hover:ring-2 hover:ring-[#FCCF2F] has-[:checked]:ring-2 has-[:checked]:ring-[#FCCF2F]">
								<div class="flex items-center gap-3">
									<div class="w-6 h-6 flex shrink-0">
										<img src="{{asset('assets/images/icons/shield-tick.svg')}}" alt="icon" />
									</div>
									<div class="flex flex-col gap-1">
										<p class="font-semibold text-sm leading-[21px]">{{$product->status}}</p>
									</div>
								</div>
							</label>
						</div>
					</div>
				</div>
			</div>

			<div id="Benefits" class="flex flex-col gap-3">
				<h2 class="font-semibold">Benefits</h2>
				<div class="grid grid-cols-2 gap-4">
					@foreach ($product->benefit as $benefit)
					<div
					class="flex p-[18px_14px] outline outline-1 outline-[#EDEEF0] rounded-2xl overflow-hidden justify-start">
					<div class="flex gap-3 items-center">
						<div class="size-6 flex shrink-0">
							<img src="{{Storage::url($benefit->icon)}}" alt="icon" class="size-full" />
						</div>
						<p class="text-sm leading-[21px] font-semibold text-nowrap">{{$benefit->name}}</p>
					</div>
				</div>
					@endforeach
				</div>
			</div>
            
            <div id="Benefits" class="flex flex-col gap-3">
				<h2 class="font-semibold">Alamat</h2>
				<div id="Menus" class="flex flex-col gap-4">
					<div class="tabs-contents">
						<div id="" class="tabcontent flex flex-col gap-4">
                            @foreach($contacts as $contact)
							<label
								class="relative w-full rounded-2xl p-[18px_14px] border border-[#EDEEF0] transition-all duration-300 hover:ring-2 hover:ring-[#FCCF2F] has-[:checked]:ring-2 has-[:checked]:ring-[#FCCF2F]">
								<div class="flex items-center gap-3">
									<div class="w-6 h-6 flex shrink-0">
										<img src="{{asset('assets/images/icons/buildings.svg')}}" alt="icon" />
									</div>
									<div class="flex flex-col gap-1">
										<p class="font-semibold text-sm leading-[21px]">{{$contact->name}}</p>
										<p class="text-xs leading-[18px] text-[#6E6E70]">{{$contact->address}}</p>
										<p class="text-xs leading-[18px] text-[#6E6E70]">{{$contact->phone}}</p>
									</div>
								</div>
								<input type="radio" value="{{$contact->id}}" name="store_id" id="store_id"
									class="absolute -z-10 top-1/2 left-1/2 opacity-0" />
							</label>
                            @endforeach

						</div>
					</div>
				</div>
			</div>

			<div id="Testimonials" class="flex flex-col gap-[14px]">
				<h2 class="font-semibold">Testimonials</h2>
				<div class="flex flex-col gap-4">
					@foreach($product->testimonial as $testi)
						<div class="pb-4 border-b border-[#EDEEF0]">
							<div class="flex gap-3">
								<!-- photo -->
								<div class="size-[50px] flex shrink-0 rounded-full overflow-hidden">
									<img src="{{ Storage::url($testi->photo) }}" alt="{{ $testi->name }}" class="size-full" />
								</div>
								<div class="flex flex-col gap-[6px] w-full">
									<div class="flex items-center justify-between">
										<p class="text-sm leading-[21px] font-semibold">{{ $testi->name }}</p>
										<div class="flex gap-[2px]">
											@for($i=1; $i<=5; $i++)
												<div class="size-5 flex shrink-0">
													@if($i <= $testi->rating)
														<img src="{{ asset('assets/images/icons/Star.svg') }}" alt="star" class="size-full" />
													@else
													@endif
												</div>
											@endfor
										</div>
									</div>
									<p class="text-xs leading-5 text-[#6E6E70]">{{ $testi->message }}</p>
								</div>
							</div>
						</div>
					@endforeach
				</div>
			</div>			
		</section>
		<div id="Bottom-nav"
			class="fixed bottom-0 max-w-[640px] w-full mx-auto border-t border-[#F1F1F1] overflow-hidden z-10">
			<div class="bg-white/50 backdrop-blur-sm absolute w-full h-full"></div>
			<div class="flex items-center justify-between p-5 relative z-10">
				<div class="flex flex-col gap-1 w-fit">
					<p class="font-bold text-xl leading-[30px]">Rp {{number_format($product->price, 0, ',', '.')}}</p>
					<p class="text-sm leading-[21px]">/3 day</p>
				</div>
				{{-- <a href="/" class="rounded-full p-[12px_24px] bg-[#FCCF2F] font-bold w-fit">Rent Now</a> --}}
			</div>
		</div>
	</main>

    <script src="{{asset('customjs/details.js')}}"></script>
</body>

</html>