/** Globo terráqueo del diseño: los continentes pasan de largo y parece que gira. */
export default function Globe() {
    return (
        <div className="absolute top-1/2 left-1/2 -mt-[140px] -ml-[140px] size-[280px] rounded-full shadow-[0_0_90px_rgba(27,197,201,0.45),0_40px_80px_rgba(0,0,0,0.45)]">
            <svg viewBox="0 0 240 240" className="size-full">
                <defs>
                    <radialGradient id="globe-ocean" cx="35%" cy="30%" r="75%">
                        <stop offset="0" stopColor="#8FF3F4" />
                        <stop offset="0.35" stopColor="#1BC5C9" />
                        <stop offset="0.7" stopColor="#1F5BD8" />
                        <stop offset="1" stopColor="#0B2A5B" />
                    </radialGradient>
                    <radialGradient id="globe-shade" cx="30%" cy="25%" r="85%">
                        <stop
                            offset="0"
                            stopColor="#FFFFFF"
                            stopOpacity="0.35"
                        />
                        <stop
                            offset="0.5"
                            stopColor="#FFFFFF"
                            stopOpacity="0"
                        />
                        <stop
                            offset="1"
                            stopColor="#000814"
                            stopOpacity="0.55"
                        />
                    </radialGradient>
                    <clipPath id="globe-clip">
                        <circle cx="120" cy="120" r="110" />
                    </clipPath>
                </defs>
                <circle cx="120" cy="120" r="110" fill="url(#globe-ocean)" />
                <g clipPath="url(#globe-clip)">
                    <g className="motion-safe:animate-land">
                        <g id="globe-lands" fill="#CFF7F2" fillOpacity="0.88">
                            <path d="M30 60C45 35 95 30 125 45C140 55 135 75 118 85C105 95 100 110 88 112C75 104 60 100 50 88C38 80 26 74 30 60Z" />
                            <path d="M130 28C142 22 156 26 152 36C146 42 134 40 130 28Z" />
                            <path d="M100 122C115 115 135 120 142 135C150 150 140 170 128 190C120 205 112 214 108 206C104 190 102 172 96 158C90 145 90 128 100 122Z" />
                            <path d="M222 50C236 40 262 42 270 52C274 62 262 70 250 72C238 74 226 66 222 50Z" />
                            <path d="M226 86C246 78 276 82 286 100C294 116 288 136 276 156C266 174 254 188 246 182C240 168 238 150 230 136C222 122 214 100 226 86Z" />
                            <path d="M276 40C310 26 370 28 410 40C440 50 446 70 424 82C404 94 380 92 362 106C344 116 320 108 306 96C290 84 270 70 276 40Z" />
                            <path d="M330 104C342 104 348 118 340 132C334 124 326 114 330 104Z" />
                            <path d="M390 150C408 142 432 146 440 160C444 172 430 180 414 178C400 176 386 166 390 150Z" />
                            <circle
                                cx="118"
                                cy="150"
                                r="4.5"
                                fill="#FFB86B"
                                fillOpacity="1"
                            />
                            <circle
                                cx="118"
                                cy="150"
                                r="9"
                                fill="none"
                                stroke="#FFB86B"
                                strokeWidth="1.5"
                                fillOpacity="1"
                            />
                        </g>
                        <use href="#globe-lands" x="480" />
                    </g>
                    <g fill="none" stroke="#FFFFFF" strokeOpacity="0.22">
                        <ellipse cx="120" cy="120" rx="75" ry="110" />
                        <ellipse cx="120" cy="120" rx="38" ry="110" />
                        <path d="M120 10V230" />
                        <ellipse cx="120" cy="70" rx="99" ry="12" />
                        <ellipse cx="120" cy="120" rx="110" ry="14" />
                        <ellipse cx="120" cy="170" rx="99" ry="12" />
                    </g>
                </g>
                <circle cx="120" cy="120" r="110" fill="url(#globe-shade)" />
            </svg>
        </div>
    );
}
