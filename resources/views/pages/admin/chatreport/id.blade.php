@extends("layouts.app", ["title" => "Chat Report"])

@section("contents")

    <div class="max-w-275 mx-auto px-8 pt-12 pb-24">

        <div class="flex items-center justify-between pb-7 mb-10 border-b border-white/6">
            <div class="flex items-center gap-3">
                <img src="{{asset("assets/logo.png")}}" alt="VeinMC" class="w-8 h-8 rounded-lg object-cover">
                <span class="text-[15px] font-semibold tracking-tight">VeinMC</span>
                <span class="text-white/25">·</span>
                <span class="text-sm text-white/50 font-medium">Moderation</span>
            </div>
        </div>

        <div class="mb-10">
            <div
                class="flex items-center gap-2.5 font-['JetBrains_Mono',ui-monospace,monospace] text-[11px] tracking-[0.14em] uppercase text-[#4AB3FF] mb-3">
                <span class="inline-block w-6 h-px bg-[#4AB3FF] opacity-70"></span>
                Player chat report
            </div>
            <h1 class="text-[clamp(32px,4vw,44px)] font-medium tracking-tight leading-[1.05] mb-2">Chat activity
                review</h1>
            <p class="text-white/50 text-[15px] max-w-140 leading-relaxed">
                A complete transcript of this player's messages during the review window.
                Flagged messages are highlighted for moderator attention.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-[280px_1fr] items-start gap-5 mb-8">

            <div
                class="bg-white/2.5 border border-white/6 rounded-xl p-[22px_20px_24px] flex flex-col items-center text-center">

                <!-- Skin: replace `Steve` with the player's Minecraft username -->
                <div class="w-18 h-32.5 mb-3.5 drop-shadow-[0_8px_24px_rgba(0,0,0,0.4)]">
                    <img src="https://mc-heads.net/body/{{$report->subject->name}}" alt="{{$report->subject->name}}"
                         class="w-full h-full object-contain [image-rendering:pixelated]">
                </div>

                <div
                    class="font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.16em] uppercase text-white/25 mb-2">
                    Subject
                </div>

                <div class="font-['JetBrains_Mono',monospace] text-[15px] font-medium leading-tight">
                    {{--                    <span class="text-[#55FF55]">P</span>--}}
                    {{--                    <span class="text-[#555555]"> | </span>--}}
                    <span class="text-[#AAAAAA]">{{$report->subject->name}}</span>
                </div>
            </div>

            <div class="flex flex-col gap-3 min-w-0">

                <div
                    class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-white/6 border border-white/6 rounded-xl overflow-hidden">

                    <div class="bg-[#0E1424] p-[18px_20px] flex flex-col gap-3.5">
                        <div
                            class="font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase text-white/25">
                            Total messages
                        </div>
                        <div>
                            <div
                                class="text-[28px] font-medium leading-none tracking-tight tabular-nums">{{$report->total}}</div>
                            <div class="text-[11px] text-white/50 mt-1">During review window</div>
                        </div>
                    </div>

                    <div class="bg-[#0E1424] p-[18px_20px] flex flex-col gap-3.5">
                        <div
                            class="font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase text-white/25 flex items-center gap-2">
                            <span
                                class="w-1.5 h-1.5 rounded-full bg-[#FF6B7A] shadow-[0_0_0_4px_rgba(255,107,122,0.08)]"></span>
                            Flagged
                        </div>
                        <div>
                            <div
                                class="text-[28px] font-medium leading-none tracking-tight tabular-nums text-[#FF6B7A]">
                                {{$report->warning}}
                            </div>
                            @if($report->warning > 0)
                                <div class="text-[11px] text-white/50 mt-1">{{$report->warning}} violations detected
                                </div>
                            @else
                                <div class="text-[11px] text-white/50 mt-1">No violations detected</div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-[#0E1424] p-[18px_20px] flex flex-col gap-3.5">
                        <div
                            class="font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase text-white/25">
                            Opened
                        </div>
                        <div>
                            <div class="font-['JetBrains_Mono',monospace] text-[15px] font-medium leading-none">
                                {{$report->createdDate->format("M d, Y")}}
                            </div>
                            <div class="text-[11px] text-white/50 mt-1">{{$report->createdDate->format("H:m")}}</div>
                        </div>
                    </div>

                </div>

                <div
                    class="bg-white/2.5 border border-white/6 rounded-lg px-4.5 py-3 flex items-center gap-3.5">
                    <span
                        class="font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase text-white/25 whitespace-nowrap">Report ID</span>
                    <span class="font-['JetBrains_Mono',monospace] text-[13px] break-all">{{$report->id}}</span>
                </div>
            </div>
        </div>

        <div class="bg-white/2.5 border border-white/6 rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/6">
                <div class="font-['JetBrains_Mono',monospace] text-[11px] tracking-[0.16em] uppercase text-white/50">
                    Transcript
                </div>
                <div class="flex items-center gap-2 text-xs text-white/25">
                    <span class="w-2 h-2 rounded-sm bg-[#FF6B7A]"></span>
                    <span>Flagged messages</span>
                </div>
            </div>

            <ol class="list-none">

                @foreach($report->messages as $message)
                    @if($message->isSwear)
                        <li class="relative grid grid-cols-[44px_140px_100px_1fr] items-center gap-4 px-6 py-3.5 border-b border-white/6 bg-[#FF6B7A]/8 hover:bg-[#FF6B7A]/12 transition-colors">
                            <span class="absolute left-0 top-0 bottom-0 w-0.75 bg-[#FF6B7A]"></span>
                            <span class="font-['JetBrains_Mono',monospace] text-[11px] text-[#FF6B7A]/70 tabular-nums">{{ Str::padLeft($loop->index +1,2)}}</span>
                            <span class="font-['JetBrains_Mono',monospace] text-xs text-white/50 tabular-nums">{{$message->date->format("Y-m-d H:i:s")}}</span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#4AB3FF]/10 text-[#4AB3FF] text-[11px] font-['JetBrains_Mono',monospace] font-medium w-fit">{{$message->server}}</span>
                            <span class="text-sm text-[#FF6B7A]">
                                    {{$message->content}}
                                <span
                                    class="inline-flex items-center gap-1 ml-2.5 font-['JetBrains_Mono',monospace] text-[10px] tracking-widest uppercase opacity-80">
                                  <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                       stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4"/><path d="M12 17h.01"/><path
                                          d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                                  Flagged
                                </span>
                        </span>
                        </li>
                    @else
                        <li class="grid grid-cols-[44px_140px_100px_1fr] items-center gap-4 px-6 py-3.5 border-b border-white/6 hover:bg-white/4.5 transition-colors">
                            <span
                                class="font-['JetBrains_Mono',monospace] text-[11px] text-white/25 tabular-nums">{{ Str::padLeft($loop->index +1,2)}}</span>
                            <span
                                class="font-['JetBrains_Mono',monospace] text-xs text-white/50 tabular-nums">{{$message->date->format("Y-m-d H:i:s")}}</span>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#4AB3FF]/10 text-[#4AB3FF] text-[11px] font-['JetBrains_Mono',monospace] font-medium w-fit">{{$message->server}}</span>
                            <span class="text-sm">{{$message->content}}</span>
                        </li>
                    @endif
                @endforeach

            </ol>
        </div>

    </div>
@endsection
