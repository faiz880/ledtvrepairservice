<?php
/**
 * Repair services offered. Order = display order.
 * 'image' keys refer to config/images.php.
 */
return [
    'led-tv-repair' => [
        'name'     => 'LED TV Repair',
        'icon'     => 'tv',
        'image'    => 'service',
        'seo_title'=> 'LED TV Repair Service in Greater Noida West | Doorstep Repair',
        'meta'     => 'LED TV repair at home in Greater Noida West. No picture, no power, lines on screen, dim display or sound faults diagnosed on-site for all brands.',
        'short'    => 'No picture, no power, lines, flicker or a dim screen. We trace the fault on-site and explain it before we touch a screwdriver.',
        'intro'    => [
            'An LED TV is really three systems working together: the panel that makes the picture, the LED backlight behind it, and the boards that power and control everything. When one of them fails, the symptoms often look alike. A black screen with sound can be a backlight fault; a TV that clicks but never starts usually points to the power supply.',
            'Our technician checks each section in turn at your home, tells you what has failed and what the repair involves, and only starts once you agree to the cost. We repair LED TVs from all the major brands, including Samsung, LG, Sony, Xiaomi, TCL, Panasonic, Vu and Haier.',
        ],
        'faults'   => ['TV has sound but no picture', 'Standby light on but TV does not start', 'Screen flickers, goes dark or turns off by itself', 'Vertical or horizontal lines on the display', 'Half the screen dark or patchy brightness', 'No sound, crackling or distorted audio'],
        'faqs'     => [
            ['q' => 'My LED TV has sound but the screen is black. Can it be fixed?', 'a' => 'Very often, yes. Sound with a black screen usually means the LED backlight strips or the backlight driver has failed while the rest of the TV still works. Shine a torch close to the screen: if you can faintly see the picture, the backlight is the likely cause.'],
            ['q' => 'Do you repair LED TVs at home?', 'a' => 'Yes. Our technician visits your home, diagnoses the fault and carries out most repairs on-site. If a repair needs workshop equipment, we explain why before moving the TV.'],
        ],
    ],
    'lcd-tv-repair' => [
        'name'     => 'LCD TV Repair',
        'icon'     => 'monitor',
        'image'    => 'backpanel',
        'seo_title'=> 'LCD TV Repair in Greater Noida West | Display & Power Faults',
        'meta'     => 'LCD TV repair at home in Greater Noida West. Discoloured picture, dead pixels, no power and display faults on older LCD TVs diagnosed and repaired.',
        'short'    => 'Older LCD sets still deserve a proper repair. Colour faults, dead areas, power problems and display issues diagnosed at home.',
        'intro'    => [
            'Many LCD televisions are still in daily use and are well worth repairing. Because they are older, faults tend to come from ageing components on the power or main board, worn backlight lamps or loose internal connections rather than the panel itself.',
            'We check the boards, connections and backlight first, because those faults are usually repairable at a reasonable cost. If the panel itself is damaged, we tell you honestly whether a repair makes sense for the age and size of your TV.',
        ],
        'faults'   => ['Discoloured, inverted or washed-out picture', 'Dead pixels or dark areas on the screen', 'TV does not power on', 'Picture appears for a few seconds then disappears', 'No signal from HDMI or set-top box inputs'],
        'faqs'     => [
            ['q' => 'Is it worth repairing an old LCD TV?', 'a' => 'It depends on the fault. Power and board faults are often inexpensive to repair. Panel damage on an older TV can cost more than the TV is worth, and in that case we will tell you so before any work starts.'],
            ['q' => 'Can you fix a discoloured LCD picture?', 'a' => 'Colour faults usually come from the T-con board, a loose ribbon cable or the main board. These can often be repaired once the faulty part is identified.'],
        ],
    ],
    'smart-tv-repair' => [
        'name'     => 'Smart TV Repair',
        'icon'     => 'wifi',
        'image'    => 'smarttv',
        'seo_title'=> 'Smart TV Repair in Greater Noida West | Wi-Fi, Apps, Software',
        'meta'     => 'Smart TV repair at home in Greater Noida West. Wi-Fi not connecting, apps crashing, stuck on logo, boot loops and remote pairing problems fixed.',
        'short'    => 'Stuck on the logo, apps crashing, Wi-Fi dropping or remote not pairing. Software and hardware faults on all smart TV brands.',
        'intro'    => [
            'A smart TV is a television with a small computer inside, so it can develop computer-style problems: corrupted software, a full memory, a failing Wi-Fi module or a main board that restarts in a loop.',
            'We start with the simple fixes such as software resets and updates, then move to hardware checks if the fault persists. Our aim is to get your apps, streaming and connectivity working again without replacing parts that do not need replacing.',
        ],
        'faults'   => ['TV stuck on the brand logo or restarting repeatedly', 'Wi-Fi not connecting or dropping out', 'Apps freezing, crashing or not installing', 'Remote or voice remote not pairing', 'Slow, laggy menus and storage-full errors'],
        'faqs'     => [
            ['q' => 'My smart TV is stuck on the logo screen. What does that mean?', 'a' => 'A TV stuck on its logo is usually a software or memory (eMMC) problem on the main board. Sometimes a software reflash fixes it; in other cases the memory chip or main board needs repair.'],
            ['q' => 'Can you fix Wi-Fi problems on a smart TV?', 'a' => 'Yes. We check network settings and software first, then test the Wi-Fi module and its connection to the main board if the issue continues.'],
        ],
    ],
    'tv-backlight-repair' => [
        'name'     => 'TV Backlight Repair',
        'icon'     => 'bulb',
        'image'    => 'strips',
        'seo_title'=> 'TV Backlight Repair in Greater Noida West | Dark or Dim Screen',
        'meta'     => 'Dark or dim TV screen but sound still works? LED TV backlight strip repair and replacement at home in Greater Noida West for Samsung, LG, Sony, Mi, TCL and more.',
        'short'    => 'Dark or dim screen while the sound still plays is the classic sign of a backlight fault. We repair or replace the LED strips.',
        'intro'    => [
            'Behind every LED TV screen are strips of small LEDs that light the picture. These LEDs run warm for years, and when one fails the whole strip, and often the whole screen, goes dark. The TV still works; you just cannot see the picture.',
            'Backlight repair means opening the TV carefully, removing the panel and diffuser layers, and replacing the faulty LED strips. It is delicate work, and done properly it brings a TV with a perfectly good panel back to full brightness.',
        ],
        'faults'   => ['Sound works but the screen is black', 'Picture visible only with a torch held close', 'Dim screen or uneven brightness', 'Dark patches or bands across the picture', 'Screen lights up briefly then goes dark'],
        'faqs'     => [
            ['q' => 'How do I know if my TV needs backlight repair?', 'a' => 'Turn the TV on in a dark room and shine a torch at the screen from close up. If you can see a faint picture or menu, the panel is working and the backlight has failed.'],
            ['q' => 'Do you replace all the LED strips or only the faulty one?', 'a' => 'We test the strips and advise you. When one LED has failed through age, the others are often close behind, so replacing the full set can be the longer-lasting option. The choice is always yours.'],
        ],
    ],
    'tv-motherboard-repair' => [
        'name'     => 'TV Motherboard & Power Supply Repair',
        'nav_name' => 'Motherboard & Power Supply',
        'icon'     => 'chip',
        'image'    => 'motherboard',
        'seo_title'=> 'TV Motherboard & Power Supply Repair | Greater Noida West',
        'meta'     => 'TV motherboard and power supply repair in Greater Noida West. TV not turning on, restarting, clicking or no signal, repaired at component level.',
        'short'    => 'Not turning on, clicking, restarting or showing no signal. Main board and power board faults repaired at component level where possible.',
        'intro'    => [
            'The main board (often called the motherboard) processes the picture and sound, while the power supply board feeds every part of the TV. Faults on these boards cause some of the most common complaints: a TV that will not start, a red standby light that blinks, or a set that keeps switching itself off.',
            'Where possible we repair the board at component level, replacing the failed capacitor, regulator or IC rather than the entire board. That is often the more economical repair. If a board is beyond repair, we explain the replacement option and its cost before going ahead.',
        ],
        'faults'   => ['TV completely dead, no standby light', 'Standby light blinking or clicking sound', 'TV turns off or restarts on its own', 'No signal on HDMI or antenna inputs', 'Burning smell or visible damage after a power surge'],
        'faqs'     => [
            ['q' => 'Can a TV motherboard be repaired instead of replaced?', 'a' => 'Often, yes. Many board faults come from a single failed component. Component-level repair fixes that part and keeps the rest of the board, which usually costs less than a full replacement.'],
            ['q' => 'My TV stopped working after a power cut. What failed?', 'a' => 'Voltage spikes most often damage the power supply board first. We test the power board and the main board to find exactly what failed.'],
        ],
    ],
    'tv-screen-repair' => [
        'name'     => 'TV Screen Repair',
        'icon'     => 'screen',
        'image'    => 'cracked',
        'seo_title'=> 'LED TV Screen Repair & Panel Replacement | Greater Noida West',
        'meta'     => 'Cracked or damaged LED TV screen? Screen line faults, dead zones and panel replacement in Greater Noida West. Send photos on WhatsApp for an estimate first.',
        'short'    => 'Cracked panels, lines across the picture and dead zones. We check connectors first, then quote for panel replacement if it is needed.',
        'intro'    => [
            'A physically cracked screen means the panel itself has to be replaced; it cannot be patched. Lines across the picture are different. They are sometimes caused by a loose ribbon cable or a faulty T-con board, which costs far less to fix, so we always check those first.',
            'Panel prices vary a lot between models and sizes. Send clear photos of the damage and your TV model number on WhatsApp and we will tell you what the repair is likely to involve before a visit is booked.',
        ],
        'faults'   => ['Cracked or shattered screen', 'Vertical or horizontal lines across the display', 'A section of the screen with no picture', 'Pressure marks or spreading dark patches', 'Picture split, doubled or shaking'],
        'faqs'     => [
            ['q' => 'Can lines on a TV screen be fixed without replacing the panel?', 'a' => 'Sometimes. Lines can come from a loose ribbon cable, a T-con board fault or the panel itself. We check the cables and boards first because those repairs cost much less.'],
            ['q' => 'How can I get a screen repair estimate quickly?', 'a' => 'Send photos of the damage and the model number from the sticker on the back of the TV on WhatsApp. We will share what the repair is likely to involve.'],
        ],
    ],
    'tv-installation' => [
        'name'     => 'TV Installation & Setup',
        'nav_name' => 'TV Installation',
        'icon'     => 'tool',
        'image'    => 'install',
        'seo_title'=> 'TV Installation & Setup Service in Greater Noida West',
        'meta'     => 'TV installation and setup at home in Greater Noida West. Unboxing, stand or wall placement, cable management, set-top box and smart TV app setup.',
        'short'    => 'Unboxing, placement, cable connections and smart TV setup, so your new TV works properly from day one.',
        'intro'    => [
            'Large modern TVs are thin and easy to damage while unboxing and placing them. We handle the TV safely, fit the stand or prepare it for wall mounting, and connect your set-top box, soundbar and other devices.',
            'For smart TVs we connect Wi-Fi, sign you in to your apps if you wish, and check the picture and sound settings so the TV looks right in your room.',
        ],
        'faults'   => ['Safe unboxing and inspection of the TV', 'Table-top stand fitting and placement', 'Set-top box, soundbar and HDMI connections', 'Wi-Fi, app and account setup on smart TVs', 'Basic picture and sound calibration'],
        'faqs'     => [
            ['q' => 'Do you install TVs bought online?', 'a' => 'Yes. We install TVs regardless of where they were bought. Keep the box and accessories handy for the visit.'],
            ['q' => 'Can you set up my smart TV apps as well?', 'a' => 'Yes. We connect the TV to your Wi-Fi and help sign in to your apps. You enter your own passwords; we never need to know them.'],
        ],
    ],
    'tv-wall-mounting' => [
        'name'     => 'TV Wall Mounting',
        'icon'     => 'mount',
        'image'    => 'wallmount',
        'seo_title'=> 'TV Wall Mounting in Greater Noida West | Fixed & Tilt Brackets',
        'meta'     => 'Professional TV wall mounting in Greater Noida West. Fixed, tilting and full-motion brackets fitted securely at the right height, with neat cable management.',
        'short'    => 'Fixed, tilting or full-motion brackets fitted securely at the right height, with tidy cable management.',
        'intro'    => [
            'A wall-mounted TV needs a bracket rated for its size and weight, fixings suited to the wall, and a height that is comfortable to watch from your sofa. We check all three before drilling.',
            'We can mount a TV on a new bracket or refit a TV that was taken down for repair, and we keep cables as tidy as your wall allows.',
        ],
        'faults'   => ['Fixed, tilting and full-motion bracket fitting', 'Wall check before drilling', 'Viewing height and level alignment', 'Cable management for a tidy finish', 'Re-mounting after repair or house move'],
        'faqs'     => [
            ['q' => 'Do you bring the wall bracket?', 'a' => 'Many TVs come with a bracket in the box. If yours does not, tell us your TV size and model when booking and we will advise on a suitable bracket.'],
            ['q' => 'Can you mount a TV on any wall?', 'a' => 'Most brick and concrete walls are fine. Hollow or weak walls need different fixings or may not be suitable for heavy TVs. We check the wall before starting.'],
        ],
    ],
];
