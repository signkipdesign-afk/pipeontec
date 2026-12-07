<?php
/**
 * Complete Static Catalog of PIPEONTEC's 10 Specialized Pipeline Engineering Services.
 */
function pt_get_services(): array {
    return [
        'hot-tapping-line-stopping-services' => [
            'slug'       => 'hot-tapping-line-stopping-services',
            'title'      => 'Hot Tapping & Line Stopping',
            'icon'       => 'flame',
            'image_url'  => '/assets/img/our-value.jpg',
            'summary'    => 'Live pressurized branch connections, valve insertions, and temporary pipeline isolation up to 48 inches without shutting down plant operations.',
            'content'    => '
                <h2>Zero-Shutdown Pipeline Modifications &amp; Isolation</h2>
                <p>PIPEONTEC executes ASME PCC-2 and API 2201 compliant <strong>Hot Tapping (Under-Pressure Drilling)</strong> and <strong>Line Stopping (Flow Isolation)</strong> across oil &amp; gas, petrochemical, power, and district cooling networks in the Middle East, Caspian, and Africa.</p>
                <p>By installing a split-tee fitting and sandwich valve onto a live, pressurized line, our certified technicians drill into the operating pipe and deploy a hydraulic plugging head—allowing downstream repairs, valve replacements, or pipeline rerouting without depressurizing the main system.</p>
                <h3>Technical Scope &amp; Capabilities</h3>
                <ul>
                    <li><strong>Pipe Size Range:</strong> ½&quot; to 48&quot; (and custom larger diameters) across carbon steel, stainless steel, duplex, HDPE, and GRE piping.</li>
                    <li><strong>Operating Pressures:</strong> Vacuum up to 100+ bar (ANSI Class 150# to 1500#).</li>
                    <li><strong>Temperature Range:</strong> -20°C to +350°C for crude oil, natural gas, steam, chemicals, and chilled/potable water.</li>
                    <li><strong>Single &amp; Double Block Configurations:</strong> Double-block-and-bleed isolation with bypass loops to maintain continuous downstream supply.</li>
                </ul>
                <h3>Typical Applications</h3>
                <p>Branch tie-ins for plant expansions, leaking isolation valve replacement, corroded pipe spool change-outs, and emergency pipeline rerouting.</p>
            ',
            'highlights' => "Live tie-ins & branch connections from ½\" to 48\"\nANSI 150# to 1500# pressure ratings\nAPI 2201 & ASME PCC-2 compliant procedures\n24/7 rapid mobilization from Dubai, UAE",
            'faqs'       => "Can hot tapping be performed on sour gas or high-temperature steam lines? | Yes. We engineer specialized fittings, seals, and metallurgy rated for sour service (NACE) and high-temperature steam.\nIs a plant shutdown required for line stopping? | No. A temporary bypass can be installed between two line-stop heads so downstream flow continues uninterrupted.",
        ],
        'process-pipeline-services' => [
            'slug'       => 'process-pipeline-services',
            'title'      => 'Process & Pipeline Services',
            'icon'       => 'activity',
            'image_url'  => 'https://pipeontec.com/wp-content/uploads/2025/04/hydrostatic-testing-services-of-pipe-line-and-fire-extingusher-1.jpg',
            'summary'    => 'Pre-commissioning, hydrostatic pressure testing, nitrogen purging, chemical cleaning, and commissioning support for leak-free plant startups.',
            'content'    => '
                <h2>Ensuring Leak-Free Plant Startups &amp; Turnarounds</h2>
                <p>PIPEONTEC delivers end-to-end <strong>Process &amp; Pipeline Pre-Commissioning Services</strong> to verify mechanical integrity, cleanliness, and dryness before hydrocarbons or process fluids are introduced.</p>
                <h3>Core Pre-Commissioning Services</h3>
                <ul>
                    <li><strong>Hydrostatic &amp; Pneumatic Testing:</strong> High-pressure pump skids, calibrated digital chart recorders, and ASME B31.3 / B31.4 / B31.8 test certification.</li>
                    <li><strong>Nitrogen Purging &amp; Helium Leak Detection:</strong> Inerting process systems to &lt;1% O₂ and pinpointing micro-leaks down to parts-per-million sensitivity.</li>
                    <li><strong>Chemical Cleaning &amp; Lube Oil Flushing:</strong> High-velocity turbulent flushing to remove mill scale, weld slag, and debris to NAS 1638 / ISO 4406 cleanliness grades.</li>
                    <li><strong>Dewatering &amp; Vacuum Drying:</strong> Foam pigging and vacuum/dry-air dehydration to achieve dew points below -20°C.</li>
                </ul>
            ',
            'highlights' => "Hydrostatic testing up to 1,000 bar\nNitrogen/Helium leak testing for zero-leak startups\nHigh-velocity lube oil & chemical flushing\nComplete QA/QC test dossiers & certification",
            'faqs'       => "Do you supply calibrated test manifolds and digital recorders? | Yes, all pressure gauges, relief valves, and digital data loggers are supplied with valid calibration certificates.\nCan you support turnaround (TAR) schedules? | Yes, our multi-crew teams operate 24/7 during plant turnarounds to compress critical-path schedules.",
        ],
        'pipe-freezing' => [
            'slug'       => 'pipe-freezing',
            'title'      => 'Pipe Freezing',
            'icon'       => 'snowflake',
            'image_url'  => '/assets/img/how-we-work.jpg',
            'summary'    => 'Non-intrusive cryogenic liquid-nitrogen ice plug isolation for valve replacement, pipe modification, and hydrostatic testing without draining.',
            'content'    => '
                <h2>Non-Intrusive Cryogenic Pipeline Isolation</h2>
                <p><strong>Cryogenic Pipe Freezing</strong> creates a solid, pressure-retaining ice plug inside a static pipeline using controlled liquid nitrogen (LN₂) circulated through a custom-engineered freezing jacket—eliminating the need to drain large chilled water, firewater, or process systems.</p>
                <h3>Engineering Advantages</h3>
                <ul>
                    <li><strong>No Welding or Pipe Penetration:</strong> Ideal for lines where hot work or mechanical fittings are not permitted.</li>
                    <li><strong>Zero System Drainage:</strong> Saves thousands of liters of treated chilled water, glycol, or process fluid and eliminates air-bleeding delays.</li>
                    <li><strong>Wide Diameter Coverage:</strong> ½&quot; to 36&quot; pipelines across carbon steel, copper, stainless steel, and ductile iron.</li>
                    <li><strong>Continuous Thermal Monitoring:</strong> Multi-point thermocouples monitor pipe wall temperature throughout the freeze to protect metallurgy.</li>
                </ul>
            ',
            'highlights' => "Zero hot work or pipe cutting required for isolation\nPreserves treated water, glycol & chemical inventories\nSafe for carbon steel, stainless steel & copper lines\nReal-time thermocouple & pressure monitoring",
            'faqs'       => "Is cryogenic freezing safe for carbon steel pipes? | Yes. Our technicians control cooling rates and monitor wall temperatures continuously to prevent thermal shock.\nWhat fluids can be frozen? | Water, brine, glycol mixtures, crude oil, diesel, and many chemical slurries under static (zero-flow) conditions.",
        ],
        'leak-sealing-live-repair' => [
            'slug'       => 'leak-sealing-live-repair',
            'title'      => 'Leak Sealing & Live Repair',
            'icon'       => 'shield',
            'image_url'  => 'https://pipeontec.com/wp-content/uploads/2025/06/PHOTO-2023-06-07-09-14-18-2.jpg',
            'summary'    => '24/7 emergency online leak sealing, custom-engineered enclosure clamps, and ASME PCC-2 composite wrapping under full operating pressure.',
            'content'    => '
                <h2>Stop Active Leaks Without Depressurizing</h2>
                <p>Active leaks on steam, hydrocarbon, gas, or chemical lines pose severe HSE hazards and force costly unplanned shutdowns. PIPEONTEC\'s <strong>Online Leak Sealing &amp; Composite Repair</strong> specialists engineer and install live containment systems while your plant stays online.</p>
                <h3>Repair Technologies</h3>
                <ul>
                    <li><strong>Flange &amp; Valve Gland Leak Sealing:</strong> Wire-peening and high-temperature thermosetting compound injection into custom-machined perimeter rings.</li>
                    <li><strong>Custom Enclosure Boxes &amp; Repair Clamps:</strong> Split-sleeve and box clamps engineered for elbows, tees, weldolets, and straight pipe spools.</li>
                    <li><strong>Composite Pipe Wrapping (ASME PCC-2 / ISO 24817):</strong> High-strength carbon/glass-fiber epoxy wraps restoring full hoop and axial strength to corroded or thinned piping.</li>
                </ul>
            ',
            'highlights' => "24/7 emergency response across UAE & GCC\nSteam, gas, hydrocarbon & chemical leak sealing\nASME PCC-2 & ISO 24817 certified composite wraps\nCustom CNC-machined clamps for complex geometries",
            'faqs'       => "What temperatures can your leak sealing compounds withstand? | Our specialized thermosetting sealants operate safely from cryogenic temperatures up to +550°C.\nHow long do composite wraps last? | Engineered composite repairs are designed for permanent or long-term service life (10–20+ years) per ASME PCC-2.",
        ],
        'online-valve-testing' => [
            'slug'       => 'online-valve-testing',
            'title'      => 'Online Valve Testing',
            'icon'       => 'gauge',
            'image_url'  => 'https://pipeontec.com/wp-content/uploads/2025/06/transparent-Photoroom-1.jpg',
            'summary'    => 'In-situ safety relief valve (PSV/PRV) set-pressure verification and acoustic valve passing diagnostics without removing valves from service.',
            'content'    => '
                <h2>In-Situ PSV / PRV Calibration &amp; Diagnostics</h2>
                <p>Removing safety relief valves for bench testing requires scaffolding, craneage, and system shutdowns. PIPEONTEC\'s <strong>Online Valve Testing</strong> technology verifies lift set-pressure directly on the live line using hydraulic lift-assist rigs and acoustic sensors.</p>
                <h3>Key Benefits</h3>
                <ul>
                    <li><strong>No Valve Removal:</strong> Eliminates flange break-out risks and reduces turnaround duration by up to 70%.</li>
                    <li><strong>Digital Force-Displacement Curve:</strong> Computerized load cells and acoustic transducers capture exact simmer and pop pressure.</li>
                    <li><strong>Passing Valve Detection:</strong> Ultrasonic/acoustic diagnostics identify internal seat leakage in isolation valves while pressurized.</li>
                </ul>
            ',
            'highlights' => "Live PSV/PRV set-pressure verification\nComputerized digital test reports & certification\nZero flange break-out or system depressurization\nUltrasonic internal valve passing diagnostics",
            'faqs'       => "Is online PSV testing accepted by plant insurers and regulators? | Yes, ASME and API 576 recognize in-situ assist-lift testing when performed with calibrated load-cell systems.",
        ],
        'valve-flushing-lubrication' => [
            'slug'       => 'valve-flushing-lubrication',
            'title'      => 'Valve Flushing & Lubrication',
            'icon'       => 'gauge',
            'image_url'  => 'https://pipeontec.com/wp-content/uploads/2025/06/Valve-Flushing-Lubrication.jpeg',
            'summary'    => 'High-pressure valve seat flushing, sealant injection, and stem lubrication to restore seized or passing ball, gate, and plug valves.',
            'content'    => '
                <h2>Restoring Seized &amp; Passing Valves Online</h2>
                <p>Over time, scale, sand, and dried grease cause pipeline ball, gate, and plug valves to seize or pass internally. PIPEONTEC provides <strong>Online Valve Flushing &amp; Lubrication</strong> using 10,000 PSI hydraulic injection pumps to free stuck seats and restore bubble-tight shutoff.</p>
                <h3>Service Scope</h3>
                <ul>
                    <li><strong>Penetrating Flush Injection:</strong> Dissolves hardened hydrocarbons, scale, and debris from seat cavities.</li>
                    <li><strong>Synthetic Valve Sealants &amp; Greases:</strong> High-viscosity hydrocarbon-resistant lubricants restore stem operation and seat sealing.</li>
                    <li><strong>Preventive Maintenance Contracts:</strong> Scheduled valve health programs for tank farms, pipelines, and wellheads.</li>
                </ul>
            ',
            'highlights' => "Frees seized ball, gate & plug valves online\n10,000 PSI hydraulic sealant & cleaner injection\nRestores bubble-tight isolation before turnarounds\nHydrocarbon, sour gas & high-temp compatible",
            'faqs'       => "Can you fix a passing valve without replacing it? | In many cases, flushing seat debris and injecting synthetic valve sealant restores tight shutoff without valve replacement.",
        ],
        'bolt-torquing-tensioning' => [
            'slug'       => 'bolt-torquing-tensioning',
            'title'      => 'Bolt Torquing & Tensioning',
            'icon'       => 'wrench',
            'image_url'  => 'https://pipeontec.com/wp-content/uploads/2025/06/IMG_1284-1.png',
            'summary'    => 'Controlled hydraulic bolt torquing, multi-stud bolt tensioning, and ASME PCC-1 flange joint integrity management for leak-free startups.',
            'content'    => '
                <h2>ASME PCC-1 Controlled Flange Management</h2>
                <p>Improper bolt preload is the leading cause of flange leaks during plant startups. PIPEONTEC\'s <strong>Bolt Torquing &amp; Tensioning</strong> teams deliver calibrated, uniform gasket compression across critical high-pressure flanges, heat exchangers, and vessel closures.</p>
                <h3>Equipment &amp; Methodology</h3>
                <ul>
                    <li><strong>Hydraulic Torque Wrenches:</strong> Square-drive and low-clearance cassette wrenches from 100 Nm to 70,000+ Nm.</li>
                    <li><strong>Hydraulic Bolt Tensioners:</strong> Simultaneous multi-stud tensioning (up to 100% or 50% coverage) for zero-torsion axial preload.</li>
                    <li><strong>Ultrasonic Bolt Load Verification:</strong> Digital elongation measurement and flange tagging for full QA traceability.</li>
                </ul>
            ',
            'highlights' => "Hydraulic torque & tensioning up to 70,000 Nm\nSimultaneous multi-stud tensioning for zero torsion\nASME PCC-1 certified bolting technicians\nFull digital flange torque & tag records",
            'faqs'       => "When should I choose bolt tensioning over torquing? | Tensioning is preferred on large-diameter, high-pressure flanges (ANSI 900#–2500#) where friction variance must be eliminated.",
        ],
        'onsite-machining-cold-cutting' => [
            'slug'       => 'onsite-machining-cold-cutting',
            'title'      => 'Flange Facing & Cold Pipe Cutting',
            'icon'       => 'cog',
            'image_url'  => '/assets/img/why-choose.jpg',
            'summary'    => 'Spark-free pneumatic/hydraulic cold pipe cutting, weld-prep beveling, and in-situ flange facing for hazardous refinery and offshore zones.',
            'content'    => '
                <h2>Precision In-Situ Machining Without Hot Work</h2>
                <p>PIPEONTEC brings machine-shop tolerances directly to your plant floor. Our <strong>Flange Facing &amp; Cold Pipe Cutting</strong> equipment eliminates sparks and open flames—making it safe for Zone 1 / Zone 2 hazardous hydrocarbon environments.</p>
                <h3>Machining Capabilities</h3>
                <ul>
                    <li><strong>In-Situ Flange Facing:</strong> ID-mounted and OD-mounted facers from 1&quot; to 120&quot; machining phonographic serrated (Ra 3.2–6.3 µm), RTJ grooves, and lens-ring seats.</li>
                    <li><strong>Cold Pipe Cutting &amp; Beveling:</strong> Split-frame clamshell cutters for simultaneous cutting and J-bevel/V-bevel weld preparation on heavy-wall pipes.</li>
                    <li><strong>Pipe End Prep &amp; Counterboring:</strong> Precision alignment for orbital and automated TIG welding.</li>
                </ul>
            ',
            'highlights' => "Spark-free cold cutting for hazardous Zone 1/2 areas\nIn-situ flange facing from 1\" to 120\" diameter\nASME B16.5 phonographic & RTJ groove finishes\nSimultaneous cut & weld-bevel preparation",
            'faqs'       => "Does cold cutting require a hot work permit? | Cold cutting eliminates sparks and open flames, significantly reducing hot-work risk compared to oxy-fuel or abrasive cutting.",
        ],
        'pigging-inline-inspection' => [
            'slug'       => 'pigging-inline-inspection',
            'title'      => 'Pigging & Inline Inspection',
            'icon'       => 'activity',
            'image_url'  => 'https://pipeontec.com/wp-content/uploads/2025/06/T706330139_g.jpg',
            'summary'    => 'Pipeline cleaning, gauging, caliper geometry surveys, and MFL/UT intelligent pigging for comprehensive pipeline integrity assessment.',
            'content'    => '
                <h2>Flow Assurance &amp; Pipeline Integrity Diagnostics</h2>
                <p>PIPEONTEC supports pipeline operators with end-to-end <strong>Pipeline Pigging &amp; Inline Inspection (ILI)</strong> programs to remove wax/scale deposits, verify bore geometry, and detect internal/external corrosion.</p>
                <h3>Pigging Services</h3>
                <ul>
                    <li><strong>Cleaning &amp; Batching Pigs:</strong> Foam, bidirectional, brush, and magnetic cleaning pigs to restore flow efficiency.</li>
                    <li><strong>Geometry &amp; Caliper Pigging:</strong> Multi-channel electronic caliper tools detecting dents, ovality, and bend radii.</li>
                    <li><strong>Intelligent Pigging (MFL / UT):</strong> High-resolution Magnetic Flux Leakage and Ultrasonic tools mapping wall loss and metal defects.</li>
                </ul>
            ',
            'highlights' => "Foam, brush & bidirectional cleaning pigging\nElectronic geometry & dent caliper surveys\nMFL & Ultrasonic (UT) wall-loss inspection\nTemporary pig launcher/receiver supply",
            'faqs'       => "Can you pig pipelines without permanent launchers? | Yes, we supply and install temporary pig launchers and receivers to execute cleaning and inspection runs.",
        ],
        'drilling-milling' => [
            'slug'       => 'drilling-milling',
            'title'      => 'In-situ Drilling & Surface Milling',
            'icon'       => 'cog',
            'image_url'  => 'https://pipeontec.com/wp-content/uploads/2025/06/LM5200-640x400-a.jpg',
            'summary'    => 'Portable CNC/linear gantry milling, stud extraction, line boring, and turbine/pump baseplate machining performed on-site.',
            'content'    => '
                <h2>Heavy Industrial On-Site Milling &amp; Line Boring</h2>
                <p>Dismantling large compressors, pump skids, or heat exchangers for workshop machining causes weeks of downtime. PIPEONTEC\'s <strong>In-Situ Drilling &amp; Surface Milling</strong> teams bring portable linear and gantry milling machines directly to your asset.</p>
                <h3>Field Machining Scope</h3>
                <ul>
                    <li><strong>Linear &amp; Gantry Surface Milling:</strong> Restoring flatness and parallelism on pump/compressor soleplates, heat exchanger division plates, and structural pads.</li>
                    <li><strong>Seized Stud Extraction &amp; Drilling:</strong> Precision EDM/mechanical removal of broken studs and re-tapping without damaging parent threads.</li>
                    <li><strong>Line Boring &amp; Journal Turning:</strong> Restoring worn bearing housings, crane pivots, and shaft journals to OEM tolerances.</li>
                </ul>
            ',
            'highlights' => "Portable linear & gantry milling up to 6 meters\nPrecision seized stud removal & thread repair\nIn-situ line boring for rotating equipment\nLaser alignment & flatness verification",
            'faqs'       => "What tolerances can on-site milling achieve? | Our rigid linear milling systems achieve flatness tolerances within 0.02 mm/m directly in the field.",
        ],
    ];
}
