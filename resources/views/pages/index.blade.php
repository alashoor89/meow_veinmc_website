@extends("layouts.app",
 [
     "class" => "bg-[#05070E] text-[#F0F4FB] font-['Space_Grotesk',ui-sans-serif,system-ui,sans-serif] antialiased overflow-x-hidden min-h-screen",
     "title" => "Minecraft Server"
 ]
 )

@section("contents")
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
        <div class="absolute inset-0
              bg-[linear-gradient(rgba(255,255,255,0.025)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.025)_1px,transparent_1px)]
              bg-size-[48px_48px]
              mask-[radial-gradient(ellipse_at_50%_40%,black_20%,transparent_70%)]
              [-webkit-mask-image:radial-gradient(ellipse_at_50%_40%,black_20%,transparent_70%)]"></div>
        <div
            class="absolute -top-50 -right-25 w-175 h-175 rounded-full blur-[80px] opacity-55 bg-[radial-gradient(circle,#4AB3FF_0%,transparent_60%)]"></div>
        <div
            class="absolute -bottom-50 -left-50 w-150 h-150 rounded-full blur-[80px] opacity-30 bg-[radial-gradient(circle,#7C5CF6_0%,transparent_60%)]"></div>
        <div
            class="absolute top-[40%] left-[30%] w-100 h-100 rounded-full blur-[80px] opacity-15 bg-[radial-gradient(circle,#4AB3FF_0%,transparent_65%)]"></div>
    </div>
    <nav class="sticky top-0 z-30 py-5 bg-[#05070E]/60 backdrop-blur-xl border-b border-white/6">
        <div class="max-w-310 mx-auto px-8 flex items-center justify-between gap-8">
            <!-- Brand -->
            <a href="#" class="flex items-center gap-3 font-semibold tracking-tight">
                <img src="{{asset('assets/logo.png')}}" alt="VeinMC"
                     class="w-9 h-9 rounded-[9px] object-cover shadow-[0_4px_20px_rgba(74,179,255,0.35)]">
                <span class="text-[17px]">VeinMC</span>
            </a>

            <!-- Nav links (hidden on mobile) -->
            <div class="hidden md:flex items-center gap-7.5 text-sm text-white/55">
                <a href="#team" class="hover:text-white transition-colors">Team</a>
                <a href="https://veinmc.tebex.io/" target="_blank" rel="noopener"
                   class="hover:text-white transition-colors">Store</a>
                <a href="https://discord.gg/veinmc" target="_blank" rel="noopener"
                   class="hover:text-white transition-colors">Discord</a>
                <span class="w-px h-4 bg-white/10 opacity-70"></span>
                <span class="text-white/25 cursor-not-allowed flex items-center gap-2">
        Wiki
        <span class="text-[11px] italic text-white/35 tracking-tight ml-0.5">— soon</span>
      </span>
            </div>

            <!-- Play Now CTA -->
            <a href="#play" class="inline-flex items-center gap-2 py-2.5 px-5 rounded-[10px] text-sm font-bold text-[#04070E]
                            bg-linear-to-br from-[#6ec5ff] to-[#4AB3FF]
                            shadow-[0_4px_22px_rgba(74,179,255,0.30),inset_0_1px_0_rgba(255,255,255,0.25)]
                            hover:shadow-[0_6px_30px_rgba(74,179,255,0.45),inset_0_1px_0_rgba(255,255,255,0.3)]
                            hover:-translate-y-px transition">
                Play Now
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M13 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </nav>
    <header id="play" class="relative py-25 md:py-17.5">
        <div class="max-w-310 mx-auto px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-[1.15fr_1fr] gap-15 lg:gap-15 items-center">

                <!-- Left: text -->
                <div>
                    <!-- Eyebrow pill -->
                    <!-- MODIFY: version range -->
                    <div
                        class="inline-flex items-center gap-2.5 py-1.5 pl-2 pr-3 mb-7 rounded-full border border-[#4AB3FF]/28 bg-[#4AB3FF]/10 font-['JetBrains_Mono',monospace] text-[11px] tracking-widest uppercase text-[#4AB3FF]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#4AB3FF] shadow-[0_0_8px_#4AB3FF]"></span>
                        Java + Bedrock · 1.8 – 26.2+
                    </div>

                    <h1 class="text-[clamp(44px,6vw,88px)] font-medium tracking-[-0.04em] leading-[0.98] mb-6">
                        A Minecraft server<br>
                        that treats you like<br>
                        a <span
                            class="bg-linear-to-br from-[#7CC7FF] via-[#4AB3FF] to-[#3A9CEE] bg-clip-text text-transparent">real</span>
                        player.
                    </h1>

                    <!-- MODIFY: subtitle copy -->
                    <p class="text-white/55 text-[clamp(15px,1.35vw,18px)] leading-[1.55] max-w-130 mb-9">
                        Community-run since 2020. Long-term survival, competitive PvP, and modes we actually maintain —
                        with moderation you'll never have to think about.
                    </p>

                    <!-- Live indicators -->
                    <div class="flex items-center flex-wrap gap-6 pt-7 border-t border-white/6">
                        <!-- MODIFY (needs JS): fetch player count from mcsrvstat.us. Static placeholder shown -->
                        <div class="flex items-center gap-2.5 text-sm text-white/55">
                            <span
                                class="w-2 h-2 rounded-full bg-[#55DD88] shadow-[0_0_0_4px_rgba(85,221,136,0.10)] animate-pulse"></span>
                            <span><span id="playerCount"
                                        class="font-['JetBrains_Mono',monospace] text-[15px] font-semibold text-white tabular-nums">—</span> players online</span>
                        </div>
                        <!-- MODIFY (needs JS): fetch Discord count from invite API. Static placeholder shown -->
                        <div class="flex items-center gap-2.5 text-sm text-white/55">
                            <span
                                class="w-2 h-2 rounded-full bg-[#5865F2] shadow-[0_0_0_4px_rgba(88,101,242,0.15)]"></span>
                            <span><span id="discordCount"
                                        class="font-['JetBrains_Mono',monospace] text-[15px] font-semibold text-white tabular-nums">—</span> in Discord</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Connect card -->
                <div class="relative rounded-[20px] p-1 border border-white/10
                  bg-linear-to-br from-[#0C1120] to-[#080B15]
                  shadow-[0_30px_80px_-20px_rgba(0,0,0,0.7),inset_0_1px_0_rgba(255,255,255,0.06)]">

                    <!-- Corner glow -->
                    <div
                        class="absolute -top-15 -right-15 w-50 h-50 bg-[#4AB3FF] blur-[80px] opacity-25 pointer-events-none"></div>

                    <!-- Tab bar -->
                    <div class="relative z-10 flex gap-1 p-2 bg-[#080B15] rounded-t-2xl">
                        <button type="button" data-tab="java" id="tabJava"
                                class="flex-1 py-3 px-3 rounded-[10px] font-['JetBrains_Mono',monospace] text-[11px] tracking-widest uppercase font-semibold transition
                         text-[#4AB3FF] bg-[#4AB3FF]/10 shadow-[inset_0_0_0_1px_rgba(74,179,255,0.28)]">Java · Premium
                        </button>
                        <button type="button" data-tab="cracked" id="tabCracked"
                                class="flex-1 py-3 px-3 rounded-[10px] font-['JetBrains_Mono',monospace] text-[11px] tracking-widest uppercase font-semibold transition
                         text-white/55 hover:text-white hover:bg-white/5">Cracked
                        </button>
                        <button type="button" data-tab="bedrock" id="tabBedrock"
                                class="flex-1 py-3 px-3 rounded-[10px] font-['JetBrains_Mono',monospace] text-[11px] tracking-widest uppercase font-semibold transition
                         text-white/55 hover:text-white hover:bg-white/5">Bedrock
                        </button>
                    </div>

                    <!-- IP panel -->
                    <div class="relative z-10 p-8 pt-8">
                        <div id="ipLabel"
                             class="font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.16em] uppercase text-white/25 mb-3">
                            Server IP · Java Premium
                        </div>
                        <div id="ipValue"
                             class="font-['JetBrains_Mono',monospace] text-[clamp(22px,2.6vw,30px)] font-medium tracking-tight mb-6 break-all bg-linear-to-b from-white to-[#B8C4DA] bg-clip-text text-transparent">
                            anything.veinmc.com
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button type="button" id="copyIpBtn"
                                    class="inline-flex items-center gap-2.5 py-3 px-5 rounded-[10px]
                           font-['JetBrains_Mono',monospace] text-[11px] tracking-widest uppercase font-bold text-[#05070E]
                           bg-linear-to-br from-[#6ec5ff] to-[#4AB3FF]
                           shadow-[0_4px_20px_rgba(74,179,255,0.30),inset_0_1px_0_rgba(255,255,255,0.28)]
                           hover:shadow-[0_6px_24px_rgba(74,179,255,0.42),inset_0_1px_0_rgba(255,255,255,0.32)]
                           hover:-translate-y-px transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                <span id="copyIpLabel">Copy IP</span>
                            </button>

                            <button type="button" id="copyPortBtn"
                                    class="hidden items-center gap-2.5 py-3 px-5 rounded-[10px]
                           font-['JetBrains_Mono',monospace] text-[11px] tracking-widest uppercase font-bold text-white/55
                           bg-white/3 border border-white/10
                           hover:bg-white/[0.07] hover:text-white hover:border-white/16 hover:-translate-y-px transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="9" y="9" width="13" height="13" rx="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                <span id="copyPortLabel">Copy Port</span>
                            </button>

                            <span id="ipPort"
                                  class="ml-auto font-['JetBrains_Mono',monospace] text-[11px] text-white/25 tracking-wider">Port 25565</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>
    <section id="community" class="pt-8 pb-24 relative">
        <div class="max-w-310 mx-auto px-8 relative z-10">

            <!-- Section head -->
            <div class="max-w-180 mx-auto text-center mb-14">
                <div
                    class="inline-flex items-center gap-2.5 mb-4 font-['JetBrains_Mono',monospace] text-[11px] tracking-[0.16em] uppercase text-[#5865F2]">
                    <span class="w-6 h-px bg-[#5865F2] opacity-50"></span>
                    Community
                    <span class="w-6 h-px bg-[#5865F2] opacity-50"></span>
                </div>
                <h2 class="text-[clamp(30px,3.8vw,46px)] font-medium tracking-tight leading-[1.08] mb-3.5">
                    Come <span class="text-[#5865F2]">hang out</span> in Discord.
                </h2>
                <p class="text-white/55 text-base leading-[1.55] max-w-140 mx-auto">
                    Live channels, events, giveaways, and the fastest way to reach the team.
                </p>
            </div>

            <!-- Discord widget iframe. src is set at runtime after we fetch the guild id from the invite API. -->
            <!-- Requires "Enable Server Widget" turned ON in Discord Server Settings → Widget. -->
            <div class="max-w-105 mx-auto relative">
                <!-- Glow behind the widget -->
                <div class="absolute -inset-4 bg-[#5865F2]/20 blur-3xl opacity-40 pointer-events-none"></div>
                <div
                    class="relative rounded-[20px] border border-[#5865F2]/25 bg-[#0C1120] p-1.5 shadow-[0_30px_80px_-20px_rgba(88,101,242,0.35)] overflow-hidden">
                    <iframe id="discordWidget"
                            src=""
                            title="VeinMC Discord"
                            class="block w-full h-125 rounded-2xl bg-[#080B15]"
                            allowtransparency="true"
                            frameborder="0"
                            sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts"></iframe>
                </div>
                <!-- Fallback CTA (shown if the widget iframe doesn't load / server widget disabled) -->
                <div id="discordFallback" class="hidden text-center mt-6">
                    <a href="https://discord.gg/veinmc" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 py-3 px-6 rounded-[10px] font-semibold text-white bg-[#5865F2] hover:bg-[#4752C4] transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/>
                        </svg>
                        Join Discord
                    </a>
                </div>
            </div>

        </div>
    </section>
    <section class="py-24 relative">
        <div class="max-w-310 mx-auto px-8 relative z-10">

            <!-- Section head -->
            <div class="max-w-180 mx-auto text-center mb-14">
                <div
                    class="inline-flex items-center gap-2.5 mb-4 font-['JetBrains_Mono',monospace] text-[11px] tracking-[0.16em] uppercase text-[#4AB3FF]">
                    <span class="w-6 h-px bg-[#4AB3FF] opacity-50"></span>
                    Built for players
                    <span class="w-6 h-px bg-[#4AB3FF] opacity-50"></span>
                </div>
                <!-- MODIFY: section title -->
                <h2 class="text-[clamp(30px,3.8vw,46px)] font-medium tracking-tight leading-[1.08] mb-3.5">
                    Everything you'd want, <span class="text-[#4AB3FF]">nothing you wouldn't</span>.
                </h2>
                <p class="text-white/55 text-base leading-[1.55] max-w-140 mx-auto">A small server done properly. No
                    pay-to-win, no dead lobbies, no promises we can't keep.</p>
            </div>

            <!-- Feature grid -->
            <!-- MODIFY: any of the 4 feature card texts, icons, or add/remove cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <div
                    class="group relative p-7 rounded-2xl bg-white/3 border border-white/6 hover:border-[#4AB3FF]/28 hover:bg-white/5 hover:-translate-y-1 transition-all overflow-hidden">
                    <div
                        class="absolute top-0 left-0 right-0 h-px bg-linear-to-r from-transparent via-[#4AB3FF]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div
                        class="w-10 h-10 grid place-items-center rounded-[10px] bg-[#4AB3FF]/10 border border-[#4AB3FF]/28 text-[#4AB3FF] mb-4">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2"/>
                            <line x1="8" y1="21" x2="16" y2="21"/>
                            <line x1="12" y1="17" x2="12" y2="21"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold tracking-tight mb-1.5">Java + Bedrock</h3>
                    <p class="text-[13px] text-white/55 leading-[1.55]">Cross-platform from day one. Play on PC,
                        console, or mobile — everyone joins the same worlds.</p>
                </div>

                <div
                    class="group relative p-7 rounded-2xl bg-white/3 border border-white/6 hover:border-[#4AB3FF]/28 hover:bg-white/5 hover:-translate-y-1 transition-all overflow-hidden">
                    <div
                        class="absolute top-0 left-0 right-0 h-px bg-linear-to-r from-transparent via-[#4AB3FF]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div
                        class="w-10 h-10 grid place-items-center rounded-[10px] bg-[#4AB3FF]/10 border border-[#4AB3FF]/28 text-[#4AB3FF] mb-4">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold tracking-tight mb-1.5">Real moderation</h3>
                    <p class="text-[13px] text-white/55 leading-[1.55]">Active staff, automated chat filters, and
                        appeals that don't get lost. Play without worrying about who else shows up.</p>
                </div>

                <div
                    class="group relative p-7 rounded-2xl bg-white/3 border border-white/6 hover:border-[#4AB3FF]/28 hover:bg-white/5 hover:-translate-y-1 transition-all overflow-hidden">
                    <div
                        class="absolute top-0 left-0 right-0 h-px bg-linear-to-r from-transparent via-[#4AB3FF]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div
                        class="w-10 h-10 grid place-items-center rounded-[10px] bg-[#4AB3FF]/10 border border-[#4AB3FF]/28 text-[#4AB3FF] mb-4">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold tracking-tight mb-1.5">99.9% uptime</h3>
                    <p class="text-[13px] text-white/55 leading-[1.55]">Dedicated hardware, monitored around the clock.
                        When you have time to play, the server is ready.</p>
                </div>

                <div
                    class="group relative p-7 rounded-2xl bg-white/3 border border-white/6 hover:border-[#4AB3FF]/28 hover:bg-white/5 hover:-translate-y-1 transition-all overflow-hidden">
                    <div
                        class="absolute top-0 left-0 right-0 h-px bg-linear-to-r from-transparent via-[#4AB3FF]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div
                        class="w-10 h-10 grid place-items-center rounded-[10px] bg-[#4AB3FF]/10 border border-[#4AB3FF]/28 text-[#4AB3FF] mb-4">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold tracking-tight mb-1.5">Active community</h3>
                    <p class="text-[13px] text-white/55 leading-[1.55]">Thousands in Discord, events every week, and a
                        team that actually reads the feedback channel.</p>
                </div>

            </div>
        </div>
    </section>
    <section id="team" class="py-24 relative">
        <div class="max-w-310 mx-auto px-8 relative z-10">

            <!-- Section head -->
            <div class="max-w-180 mx-auto text-center mb-14">
                <div
                    class="inline-flex items-center gap-2.5 mb-4 font-['JetBrains_Mono',monospace] text-[11px] tracking-[0.16em] uppercase text-[#4AB3FF]">
                    <span class="w-6 h-px bg-[#4AB3FF] opacity-50"></span>
                    The team
                    <span class="w-6 h-px bg-[#4AB3FF] opacity-50"></span>
                </div>
                <h2 class="text-[clamp(30px,3.8vw,46px)] font-medium tracking-tight leading-[1.08] mb-3.5">
                    The people <span class="text-[#4AB3FF]">behind</span> VeinMC.
                </h2>
                <p class="text-white/55 text-base leading-[1.55] max-w-140 mx-auto">Small team, real accountability.
                    When something breaks or a player needs help, you know exactly who to talk to.</p>
            </div>

            <!-- ═════════════ Tier 1: CREATOR ═════════════ -->
            <div class="mb-14">
                <div class="text-center mb-8">
                    <div
                        class="inline-flex items-center gap-4 font-['JetBrains_Mono',monospace] text-[11px] tracking-[0.24em] uppercase font-semibold text-[#FFAA00]">
                        <span class="w-10 h-px bg-[#FFAA00] opacity-60"></span>
                        Creator
                        <span class="w-10 h-px bg-[#FFAA00] opacity-60"></span>
                    </div>
                </div>
                <div class="max-w-90 mx-auto">

                    <!-- ═════ Ahmed — Creator + Head Developer (two role pills) ═════ -->
                    <div class="group relative flex flex-col overflow-hidden rounded-[20px]
                  bg-linear-to-b from-[#0C1120] to-[#080B15] border border-white/6
                  shadow-[0_20px_50px_-20px_rgba(0,0,0,0.7)]
                  hover:border-[#FFAA00]/40 hover:-translate-y-1.5 hover:shadow-[0_25px_60px_-15px_rgba(255,170,0,0.15)]
                  transition-all duration-300">
                        <!-- Banner (subtle pattern) -->
                        <div class="relative h-22.5 border-b border-white/6 overflow-hidden
                    bg-[radial-gradient(circle_at_20%_30%,rgba(255,170,0,0.15),transparent_50%),radial-gradient(circle_at_80%_70%,rgba(74,179,255,0.10),transparent_50%),#12182A]">
                            <div
                                class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] bg-size-[14px_14px] opacity-40"></div>
                            <div
                                class="absolute inset-0 bg-[linear-gradient(180deg,transparent_30%,rgba(8,11,21,0.92)_100%)]"></div>
                        </div>

                        <div class="relative flex flex-col items-center text-center px-6 pb-6 -mt-11">
                            <!-- MC nameplate -->
                            <div class="relative z-3 inline-block py-1.5 px-3.5 mb-3 rounded bg-black/70 backdrop-blur-sm
                      font-['JetBrains_Mono',monospace] text-sm font-medium leading-tight tracking-[0.01em] whitespace-nowrap
                      [text-shadow:2px_2px_0_rgba(0,0,0,0.75)] shadow-[0_4px_12px_rgba(0,0,0,0.5)]"
                                 style="text-decoration:none">
                                <span class="text-[#FFAA00]">C</span><span class="text-[#555555]"> ︳ </span><span
                                    class="text-[#FFAA00]">_o9</span>
                            </div>

                            <!-- Skin -->
                            <div
                                class="relative w-29.5 h-50 shrink-0 mb-6 drop-shadow-[0_18px_36px_rgba(0,0,0,0.7)]">
                                <div class="w-full h-full overflow-hidden">
                                    <img src="https://mc-heads.net/body/_o9" alt="_o9"
                                         class="block w-full h-full object-contain [image-rendering:pixelated]">
                                </div>
                            </div>

                            <!-- Real name (elevated to primary identity) -->
                            <div class="text-[17px] font-semibold text-white tracking-tight mb-3">Ahmed</div>

                            <!-- Role pill (Creator is shown via the tier header above) -->
                            <div class="flex flex-wrap items-center justify-center gap-1.5 mb-6">
            <span class="inline-flex items-center gap-1.5 py-1 pl-1.5 pr-3 rounded-full
                         bg-[#4AB3FF]/10 border border-[#4AB3FF]/30
                         font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase font-bold text-[#4AB3FF]"
                  style="text-decoration:none">
              <span class="w-1.5 h-1.5 rounded-full bg-[#4AB3FF] shadow-[0_0_6px_#4AB3FF]"></span>
              Head Dev
            </span>
                            </div>

                            <!-- Discord button -->
                            <a href="https://discord.com/users/438557689346523137" target="_blank" rel="noopener"
                               class="w-full max-w-60 flex items-center gap-2.5 py-2 pl-2 pr-3.5 rounded-xl text-sm font-medium
                    bg-white/3 border border-white/10
                    hover:bg-[#5865F2]/10 hover:border-[#5865F2]/40 hover:-translate-y-px transition">
            <span
                class="w-7.5 h-7.5 grid place-items-center rounded-lg bg-[#5865F2]/14 border border-[#5865F2]/22 shrink-0">
              <svg class="w-3.75 h-3.75 text-[#5865F2]" viewBox="0 0 24 24" fill="currentColor"><path
                      d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
            </span>
                                <span class="flex-1 text-left truncate">Discord</span>
                                <svg
                                    class="w-3 h-3 opacity-40 group-hover:opacity-90 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all shrink-0"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17L17 7M8 7h9v9"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mb-14">
                <div class="text-center mb-8">
                    <div
                        class="inline-flex items-center gap-4 font-['JetBrains_Mono',monospace] text-[11px] tracking-[0.24em] uppercase font-semibold text-[#FFF06A]">
                        <span class="w-10 h-px bg-[#FFF06A] opacity-60"></span>
                        Owners
                        <span class="w-10 h-px bg-[#FFF06A] opacity-60"></span>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 max-w-95 sm:max-w-none mx-auto">

                    <!-- ═════ Saad — Owner ═════ -->
                    <div class="group relative flex flex-col overflow-hidden rounded-[20px]
                  bg-linear-to-b from-[#0C1120] to-[#080B15] border border-white/6
                  shadow-[0_20px_50px_-20px_rgba(0,0,0,0.7)]
                  hover:border-[#FFF06A]/40 hover:-translate-y-1.5 hover:shadow-[0_25px_60px_-15px_rgba(255,240,106,0.12)]
                  transition-all duration-300">
                        <div class="relative h-22.5 border-b border-white/6 overflow-hidden
                    bg-[radial-gradient(circle_at_20%_30%,rgba(255,240,106,0.12),transparent_50%),radial-gradient(circle_at_80%_70%,rgba(74,179,255,0.10),transparent_50%),#12182A]">
                            <div
                                class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] bg-size-[14px_14px] opacity-40"></div>
                            <div
                                class="absolute inset-0 bg-[linear-gradient(180deg,transparent_30%,rgba(8,11,21,0.92)_100%)]"></div>
                        </div>
                        <div class="relative flex flex-col items-center text-center px-6 pb-6 -mt-11">
                            <div
                                class="relative z-3 inline-block py-1.5 px-3.5 mb-3 rounded bg-black/70 backdrop-blur-sm font-['JetBrains_Mono',monospace] text-sm font-medium leading-tight tracking-[0.01em] whitespace-nowrap [text-shadow:2px_2px_0_rgba(0,0,0,0.75)] shadow-[0_4px_12px_rgba(0,0,0,0.5)]"
                                style="text-decoration:none">
                                <span class="text-[#55FF55]">O</span><span class="text-[#555555]"> ︳ </span><span
                                    class="text-[#FFFF55]">Swe7I</span>
                            </div>
                            <div
                                class="relative w-29.5 h-50 shrink-0 mb-6 drop-shadow-[0_18px_36px_rgba(0,0,0,0.7)]">
                                <div class="w-full h-full overflow-hidden">
                                    <img src="https://mc-heads.net/body/Swe7I" alt="Swe7I"
                                         class="block w-full h-full object-contain [image-rendering:pixelated]">
                                </div>
                            </div>
                            <div class="text-[17px] font-semibold text-white tracking-tight mb-3">Saad</div>
                            <div class="flex flex-wrap items-center justify-center gap-1.5 mb-6">
            <span
                class="inline-flex items-center gap-1.5 py-1 pl-1.5 pr-3 rounded-full bg-[#53FC18]/10 border border-[#53FC18]/30 font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase font-bold text-[#53FC18]"
                style="text-decoration:none">
              <span class="w-1.5 h-1.5 rounded-full bg-[#53FC18] shadow-[0_0_6px_#53FC18]"></span>
              Streamer
            </span>
                            </div>
                            <!-- Two buttons stacked: Discord + Kick -->
                            <div class="w-full max-w-60 flex flex-col gap-2">
                                <a href="https://discord.com/users/1107071123738333224" target="_blank" rel="noopener"
                                   class="flex items-center gap-2.5 py-2 pl-2 pr-3.5 rounded-xl text-sm font-medium bg-white/[0.03] border border-white/10 hover:bg-[#5865F2]/10 hover:border-[#5865F2]/40 hover:-translate-y-px transition">
              <span
                  class="w-[30px] h-[30px] grid place-items-center rounded-lg bg-[#5865F2]/14 border border-[#5865F2]/22 flex-shrink-0">
                <svg class="w-[15px] h-[15px] text-[#5865F2]" viewBox="0 0 24 24" fill="currentColor"><path
                        d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
              </span>
                                    <span class="flex-1 text-left truncate">Discord</span>
                                    <svg class="w-3 h-3 opacity-40 group-hover:opacity-90 transition-all flex-shrink-0"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 17L17 7M8 7h9v9"/>
                                    </svg>
                                </a>
                                <a href="https://kick.com/abuswe7l" target="_blank" rel="noopener"
                                   class="flex items-center gap-2.5 py-2 pl-2 pr-3.5 rounded-xl text-sm font-medium bg-white/[0.03] border border-white/10 hover:bg-[#53FC18]/10 hover:border-[#53FC18]/40 hover:-translate-y-px transition">
              <span
                  class="w-[30px] h-[30px] grid place-items-center rounded-lg bg-[#53FC18]/14 border border-[#53FC18]/22 flex-shrink-0">
                <span class="text-[#53FC18] font-black text-[16px] leading-none tracking-tight">K</span>
              </span>
                                    <span class="flex-1 text-left truncate">Kick</span>
                                    <svg class="w-3 h-3 opacity-40 group-hover:opacity-90 transition-all flex-shrink-0"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 17L17 7M8 7h9v9"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ═════ Zaher — Owner ═════ -->
                    <div
                        class="group relative flex flex-col overflow-hidden rounded-[20px] bg-gradient-to-b from-[#0C1120] to-[#080B15] border border-white/[0.06] shadow-[0_20px_50px_-20px_rgba(0,0,0,0.7)] hover:border-[#FFF06A]/40 hover:-translate-y-1.5 hover:shadow-[0_25px_60px_-15px_rgba(255,240,106,0.12)] transition-all duration-300">
                        <div
                            class="relative h-[90px] border-b border-white/[0.06] overflow-hidden bg-[radial-gradient(circle_at_20%_30%,rgba(255,240,106,0.12),transparent_50%),radial-gradient(circle_at_80%_70%,rgba(74,179,255,0.10),transparent_50%),#12182A]">
                            <div
                                class="absolute inset-0 [background-image:radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:14px_14px] opacity-40"></div>
                            <div
                                class="absolute inset-0 bg-[linear-gradient(180deg,transparent_30%,rgba(8,11,21,0.92)_100%)]"></div>
                        </div>
                        <div class="relative flex flex-col items-center text-center px-6 pb-6 -mt-11">
                            <div
                                class="relative z-[3] inline-block py-1.5 px-3.5 mb-3 rounded bg-black/70 backdrop-blur-sm font-['JetBrains_Mono',monospace] text-sm font-medium leading-tight tracking-[0.01em] whitespace-nowrap [text-shadow:2px_2px_0_rgba(0,0,0,0.75)] shadow-[0_4px_12px_rgba(0,0,0,0.5)]"
                                style="text-decoration:none">
                                <span class="text-[#55FF55]">O</span><span class="text-[#555555]"> ︳ </span><span
                                    class="text-[#FFFF55]">decembeer</span>
                            </div>
                            <div
                                class="relative w-[118px] h-[200px] flex-shrink-0 mb-6 drop-shadow-[0_18px_36px_rgba(0,0,0,0.7)]">
                                <div class="w-full h-full overflow-hidden">
                                    <img src="https://mc-heads.net/body/decembeer" alt="decembeer"
                                         class="block w-full h-full object-contain [image-rendering:pixelated]">
                                </div>
                            </div>
                            <div class="text-[17px] font-semibold text-white tracking-tight mb-3">Zaher</div>
                            <div class="flex flex-wrap items-center justify-center gap-1.5 mb-6">
            <span
                class="inline-flex items-center gap-1.5 py-1 pl-1.5 pr-3 rounded-full bg-[#A78BFA]/10 border border-[#A78BFA]/30 font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase font-bold text-[#A78BFA]"
                style="text-decoration:none">
              <span class="w-1.5 h-1.5 rounded-full bg-[#A78BFA] shadow-[0_0_6px_#A78BFA]"></span>
              Advisor
            </span>
                            </div>
                            <a href="https://discord.com/users/610031350933749771" target="_blank" rel="noopener"
                               class="w-full max-w-[240px] flex items-center gap-2.5 py-2 pl-2 pr-3.5 rounded-xl text-sm font-medium bg-white/[0.03] border border-white/10 hover:bg-[#5865F2]/10 hover:border-[#5865F2]/40 hover:-translate-y-px transition">
            <span
                class="w-[30px] h-[30px] grid place-items-center rounded-lg bg-[#5865F2]/14 border border-[#5865F2]/22 flex-shrink-0">
              <svg class="w-[15px] h-[15px] text-[#5865F2]" viewBox="0 0 24 24" fill="currentColor"><path
                      d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
            </span>
                                <span class="flex-1 text-left truncate">Discord</span>
                                <svg
                                    class="w-3 h-3 opacity-40 group-hover:opacity-90 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all flex-shrink-0"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17L17 7M8 7h9v9"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- ═════ Saif — Owner ═════ -->
                    <div
                        class="group relative flex flex-col overflow-hidden rounded-[20px] bg-gradient-to-b from-[#0C1120] to-[#080B15] border border-white/[0.06] shadow-[0_20px_50px_-20px_rgba(0,0,0,0.7)] hover:border-[#FFF06A]/40 hover:-translate-y-1.5 hover:shadow-[0_25px_60px_-15px_rgba(255,240,106,0.12)] transition-all duration-300">
                        <div
                            class="relative h-[90px] border-b border-white/[0.06] overflow-hidden bg-[radial-gradient(circle_at_20%_30%,rgba(255,240,106,0.12),transparent_50%),radial-gradient(circle_at_80%_70%,rgba(74,179,255,0.10),transparent_50%),#12182A]">
                            <div
                                class="absolute inset-0 [background-image:radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:14px_14px] opacity-40"></div>
                            <div
                                class="absolute inset-0 bg-[linear-gradient(180deg,transparent_30%,rgba(8,11,21,0.92)_100%)]"></div>
                        </div>
                        <div class="relative flex flex-col items-center text-center px-6 pb-6 -mt-11">
                            <div
                                class="relative z-[3] inline-block py-1.5 px-3.5 mb-3 rounded bg-black/70 backdrop-blur-sm font-['JetBrains_Mono',monospace] text-sm font-medium leading-tight tracking-[0.01em] whitespace-nowrap [text-shadow:2px_2px_0_rgba(0,0,0,0.75)] shadow-[0_4px_12px_rgba(0,0,0,0.5)]"
                                style="text-decoration:none">
                                <span class="text-[#55FF55]">O</span><span class="text-[#555555]"> ︳ </span><span
                                    class="text-[#FFFF55]">S_IF</span>
                            </div>
                            <div
                                class="relative w-[118px] h-[200px] flex-shrink-0 mb-6 drop-shadow-[0_18px_36px_rgba(0,0,0,0.7)]">
                                <div class="w-full h-full overflow-hidden">
                                    <img src="https://mc-heads.net/body/S_IF" alt="S_IF"
                                         class="block w-full h-full object-contain [image-rendering:pixelated]">
                                </div>
                            </div>
                            <div class="text-[17px] font-semibold text-white tracking-tight mb-3">Saif</div>
                            <div class="flex flex-wrap items-center justify-center gap-1.5 mb-6">
            <span
                class="inline-flex items-center gap-1.5 py-1 pl-1.5 pr-3 rounded-full bg-[#A78BFA]/10 border border-[#A78BFA]/30 font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase font-bold text-[#A78BFA]"
                style="text-decoration:none">
              <span class="w-1.5 h-1.5 rounded-full bg-[#A78BFA] shadow-[0_0_6px_#A78BFA]"></span>
              Advisor
            </span>
                            </div>
                            <a href="https://discord.com/users/789063232010452992" target="_blank" rel="noopener"
                               class="w-full max-w-[240px] flex items-center gap-2.5 py-2 pl-2 pr-3.5 rounded-xl text-sm font-medium bg-white/[0.03] border border-white/10 hover:bg-[#5865F2]/10 hover:border-[#5865F2]/40 hover:-translate-y-px transition">
            <span
                class="w-[30px] h-[30px] grid place-items-center rounded-lg bg-[#5865F2]/14 border border-[#5865F2]/22 flex-shrink-0">
              <svg class="w-[15px] h-[15px] text-[#5865F2]" viewBox="0 0 24 24" fill="currentColor"><path
                      d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
            </span>
                                <span class="flex-1 text-left truncate">Discord</span>
                                <svg
                                    class="w-3 h-3 opacity-40 group-hover:opacity-90 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all flex-shrink-0"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17L17 7M8 7h9v9"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <div>
                <div class="text-center mb-8">
                    <div
                        class="inline-flex items-center gap-4 font-['JetBrains_Mono',monospace] text-[11px] tracking-[0.24em] uppercase font-semibold text-white/50">
                        <span class="w-10 h-px bg-white/40 opacity-60"></span>
                        Directors
                        <span class="w-10 h-px bg-white/40 opacity-60"></span>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 max-w-[780px] mx-auto">

                    <!-- ═════ Anas — Director ═════ -->
                    <div
                        class="group relative flex flex-col overflow-hidden rounded-[20px] bg-gradient-to-b from-[#0C1120] to-[#080B15] border border-white/[0.06] shadow-[0_20px_50px_-20px_rgba(0,0,0,0.7)] hover:border-white/30 hover:-translate-y-1.5 hover:shadow-[0_25px_60px_-15px_rgba(255,255,255,0.06)] transition-all duration-300">
                        <div
                            class="relative h-[90px] border-b border-white/[0.06] overflow-hidden bg-[radial-gradient(circle_at_50%_50%,rgba(255,255,255,0.06),transparent_60%),#12182A]">
                            <div
                                class="absolute inset-0 [background-image:radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:14px_14px] opacity-40"></div>
                            <div
                                class="absolute inset-0 bg-[linear-gradient(180deg,transparent_30%,rgba(8,11,21,0.92)_100%)]"></div>
                        </div>
                        <div class="relative flex flex-col items-center text-center px-6 pb-6 -mt-11">
                            <div
                                class="relative z-[3] inline-block py-1.5 px-3.5 mb-3 rounded bg-black/70 backdrop-blur-sm font-['JetBrains_Mono',monospace] text-sm font-medium leading-tight tracking-[0.01em] whitespace-nowrap [text-shadow:2px_2px_0_rgba(0,0,0,0.75)] shadow-[0_4px_12px_rgba(0,0,0,0.5)]"
                                style="text-decoration:none">
                                <span class="text-[#55FF55]">D</span><span class="text-[#555555]"> ︳ </span><span
                                    class="text-black [text-shadow:0_0_6px_rgba(255,255,255,0.35),2px_2px_0_rgba(0,0,0,0.75)]">13B</span>
                            </div>
                            <div
                                class="relative w-[118px] h-[200px] flex-shrink-0 mb-6 drop-shadow-[0_18px_36px_rgba(0,0,0,0.7)]">
                                <div class="w-full h-full overflow-hidden">
                                    <img src="https://mc-heads.net/body/13B" alt="13B"
                                         class="block w-full h-full object-contain [image-rendering:pixelated]">
                                </div>
                            </div>
                            <div class="text-[17px] font-semibold text-white tracking-tight mb-3">Anas</div>
                            <div class="flex flex-wrap items-center justify-center gap-1.5 mb-6">
            <span
                class="inline-flex items-center gap-1.5 py-1 pl-1.5 pr-3 rounded-full bg-[#34D399]/10 border border-[#34D399]/30 font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase font-bold text-[#34D399]"
                style="text-decoration:none">
              <span class="w-1.5 h-1.5 rounded-full bg-[#34D399] shadow-[0_0_6px_#34D399]"></span>
              Management
            </span>
                            </div>
                            <a href="https://discord.com/users/643412439366631425" target="_blank" rel="noopener"
                               class="w-full max-w-[240px] flex items-center gap-2.5 py-2 pl-2 pr-3.5 rounded-xl text-sm font-medium bg-white/[0.03] border border-white/10 hover:bg-[#5865F2]/10 hover:border-[#5865F2]/40 hover:-translate-y-px transition">
            <span
                class="w-[30px] h-[30px] grid place-items-center rounded-lg bg-[#5865F2]/14 border border-[#5865F2]/22 flex-shrink-0">
              <svg class="w-[15px] h-[15px] text-[#5865F2]" viewBox="0 0 24 24" fill="currentColor"><path
                      d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
            </span>
                                <span class="flex-1 text-left truncate">Discord</span>
                                <svg
                                    class="w-3 h-3 opacity-40 group-hover:opacity-90 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all flex-shrink-0"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17L17 7M8 7h9v9"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- ═════ Omar — Director ═════ -->
                    <div
                        class="group relative flex flex-col overflow-hidden rounded-[20px] bg-gradient-to-b from-[#0C1120] to-[#080B15] border border-white/[0.06] shadow-[0_20px_50px_-20px_rgba(0,0,0,0.7)] hover:border-white/30 hover:-translate-y-1.5 hover:shadow-[0_25px_60px_-15px_rgba(255,255,255,0.06)] transition-all duration-300">
                        <div
                            class="relative h-[90px] border-b border-white/[0.06] overflow-hidden bg-[radial-gradient(circle_at_50%_50%,rgba(255,255,255,0.06),transparent_60%),#12182A]">
                            <div
                                class="absolute inset-0 [background-image:radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:14px_14px] opacity-40"></div>
                            <div
                                class="absolute inset-0 bg-[linear-gradient(180deg,transparent_30%,rgba(8,11,21,0.92)_100%)]"></div>
                        </div>
                        <div class="relative flex flex-col items-center text-center px-6 pb-6 -mt-11">
                            <div
                                class="relative z-[3] inline-block py-1.5 px-3.5 mb-3 rounded bg-black/70 backdrop-blur-sm font-['JetBrains_Mono',monospace] text-sm font-medium leading-tight tracking-[0.01em] whitespace-nowrap [text-shadow:2px_2px_0_rgba(0,0,0,0.75)] shadow-[0_4px_12px_rgba(0,0,0,0.5)]"
                                style="text-decoration:none">
                                <span class="text-[#55FF55]">D</span><span class="text-[#555555]"> ︳ </span><span
                                    class="text-black [text-shadow:0_0_6px_rgba(255,255,255,0.35),2px_2px_0_rgba(0,0,0,0.75)]">Defft</span>
                            </div>
                            <div
                                class="relative w-[118px] h-[200px] flex-shrink-0 mb-6 drop-shadow-[0_18px_36px_rgba(0,0,0,0.7)]">
                                <div class="w-full h-full overflow-hidden">
                                    <img src="https://mc-heads.net/body/Defft" alt="Defft"
                                         class="block w-full h-full object-contain [image-rendering:pixelated]">
                                </div>
                            </div>
                            <div class="text-[17px] font-semibold text-white tracking-tight mb-3">Omar</div>
                            <div class="flex flex-wrap items-center justify-center gap-1.5 mb-6">
            <span
                class="inline-flex items-center gap-1.5 py-1 pl-1.5 pr-3 rounded-full bg-[#34D399]/10 border border-[#34D399]/30 font-['JetBrains_Mono',monospace] text-[10px] tracking-[0.14em] uppercase font-bold text-[#34D399]"
                style="text-decoration:none">
              <span class="w-1.5 h-1.5 rounded-full bg-[#34D399] shadow-[0_0_6px_#34D399]"></span>
              Management
            </span>
                            </div>
                            <a href="https://discord.com/users/461321207850205184" target="_blank" rel="noopener"
                               class="w-full max-w-[240px] flex items-center gap-2.5 py-2 pl-2 pr-3.5 rounded-xl text-sm font-medium bg-white/[0.03] border border-white/10 hover:bg-[#5865F2]/10 hover:border-[#5865F2]/40 hover:-translate-y-px transition">
            <span
                class="w-[30px] h-[30px] grid place-items-center rounded-lg bg-[#5865F2]/14 border border-[#5865F2]/22 flex-shrink-0">
              <svg class="w-[15px] h-[15px] text-[#5865F2]" viewBox="0 0 24 24" fill="currentColor"><path
                      d="M20.317 4.37a19.79 19.79 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
            </span>
                                <span class="flex-1 text-left truncate">Discord</span>
                                <svg
                                    class="w-3 h-3 opacity-40 group-hover:opacity-90 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 transition-all flex-shrink-0"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M7 17L17 7M8 7h9v9"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <footer class="pt-14 pb-11 mt-14 border-t border-white/6 relative">
        <div class="max-w-310 mx-auto px-8 flex flex-wrap items-center justify-between gap-6">
            <div class="flex items-center gap-3 font-semibold tracking-tight">
                <img src="{{asset("assets/logo.png")}}" alt="VeinMC" class="w-9 h-9 rounded-[9px] object-cover shadow-[0_4px_20px_rgba(74,179,255,0.35)]">
                <span class="text-[17px]">VeinMC</span>
            </div>
            <div class="flex items-center gap-6 text-[13px] text-white/55 flex-wrap">
                <a href="https://veinmc.tebex.io/" target="_blank" rel="noopener" class="hover:text-white transition">Store</a>
                <a href="https://discord.gg/veinmc" target="_blank" rel="noopener" class="hover:text-white transition">Discord</a>
                <span class="w-px h-4 bg-white/10 opacity-70"></span>
                <span class="text-white/25 cursor-not-allowed flex items-center gap-2">Wiki
        <span class="text-[11px] italic text-white/35 tracking-tight ml-0.5">— soon</span>
      </span>
                <span class="text-white/25 cursor-not-allowed flex items-center gap-2">Rules
        <span class="text-[11px] italic text-white/35 tracking-tight ml-0.5">— soon</span>
      </span>
            </div>
            <div class="text-xs text-white/25">© 2026 VeinMC · Not affiliated with Mojang</div>
        </div>
    </footer>

@endsection

@push("scripts")
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const IPS={java:{label:"Server IP · Java Premium",ip:"anything.veinmc.com",port:"25565"},cracked:{label:"Server IP · Java Cracked",ip:"cracked.veinmc.com",port:"25565"},bedrock:{label:"Server IP · Bedrock",ip:"bedrock.veinmc.com",port:"19132"}};let currentTab="java";const tabButtons=document.querySelectorAll("[data-tab]");function setActiveTab(t){currentTab=t;const e=IPS[t];document.getElementById("ipLabel").textContent=e.label,document.getElementById("ipValue").textContent=e.ip,document.getElementById("ipPort").textContent="Port "+e.port;const o=["text-[#4AB3FF]","bg-[#4AB3FF]/10","shadow-[inset_0_0_0_1px_rgba(74,179,255,0.28)]"],n=["text-white/55","hover:text-white","hover:bg-white/5"];tabButtons.forEach(e=>{const c=e.dataset.tab===t;o.forEach(t=>e.classList.toggle(t,c)),n.forEach(t=>e.classList.toggle(t,!c))}),document.getElementById("copyPortBtn").classList.toggle("hidden","bedrock"!==t),document.getElementById("copyPortBtn").classList.toggle("inline-flex","bedrock"===t)}async function copyText(t){try{await navigator.clipboard.writeText(t)}catch(e){const o=document.createElement("textarea");o.value=t,document.body.appendChild(o),o.select();try{document.execCommand("copy")}catch(t){}document.body.removeChild(o)}}function bindCopy(t,e,o,n){const c=document.getElementById(t),a=document.getElementById(e);c.addEventListener("click",async()=>{await copyText(n()),a.textContent="Copied!",setTimeout(()=>{a.textContent=o},1500)})}async function loadPlayerCount(){try{const t=await fetch("https://api.mcsrvstat.us/3/"+IPS.java.ip);if(!t.ok)throw new Error("http "+t.status);const e=await t.json(),o=document.getElementById("playerCount");e.online&&e.players?o.textContent=e.players.online.toLocaleString():o.textContent="0"}catch(t){console.warn("[playerCount] failed:",t)}}async function loadDiscordCount(){try{const t=await fetch("https://discord.com/api/v10/invites/veinmc?with_counts=true");if(!t.ok)throw new Error("http "+t.status);const e=await t.json();null!=e.approximate_member_count&&(document.getElementById("discordCount").textContent=e.approximate_member_count.toLocaleString());const o=document.getElementById("discordWidget");o&&!o.src.includes("/widget?")&&e.guild&&e.guild.id&&(o.src=`https://discord.com/widget?id=${e.guild.id}&theme=dark`,o.addEventListener("error",()=>{o.parentElement.style.display="none",document.getElementById("discordFallback").classList.remove("hidden")}))}catch(t){console.warn("[discordCount] failed:",t);const e=document.getElementById("discordFallback");e&&e.classList.remove("hidden")}}function refreshLive(){loadPlayerCount(),loadDiscordCount()}tabButtons.forEach(t=>t.addEventListener("click",()=>setActiveTab(t.dataset.tab))),bindCopy("copyIpBtn","copyIpLabel","Copy IP",()=>IPS[currentTab].ip),bindCopy("copyPortBtn","copyPortLabel","Copy Port",()=>IPS[currentTab].port),refreshLive(),setInterval(()=>{document.hidden||refreshLive()},6e4);
        });
    </script>
@endpush
