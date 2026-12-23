<?php
/**
 * English and Telugu article revisions, indexed by the clinic's blog ID.
 * 'text' matches whole visible blocks, 'paragraphs' matches their opening words.
 * A range ends before its 'before' block or includes its 'through' block.
 */
function blog_article_copy(int $id, string $language): array
{
    static $articles = [
        54 => [
            'en' => [
                'intro' => [
                    'Your gums are the foundation of your oral health. Gum',
                    '<p>Bleeding while brushing can be an early sign of gum inflammation. If it keeps happening, have your gums checked. A dentist can look for plaque, measure gum pockets and explain whether routine cleaning or deeper care would help.</p> <p><a href="/teeth-cleaning-treatment-in-rajahmundry.php">What happens during scaling</a></p>',
                ],
                'paragraphs' => [
                    'No. We use local anaesthesia to ensure you are completely' =>
                        'What you feel depends on the procedure. Your dentist may numb the area for deep cleaning. Some tenderness or sensitivity can follow. Ask how to manage it and when to call the clinic.',
                    'Gingivitis, the early stage, is completely curable' =>
                        'Early gum inflammation can often be reversed with cleaning and good daily care. More advanced gum disease needs ongoing care to control inflammation and protect the tissues supporting the teeth.',
                    'While treatment will stop them from receding further, gum tissue does' =>
                        'Receded gums usually do not grow back on their own. Your dentist can identify possible causes, explain how to reduce further damage and discuss whether specialist care could help.',
                    'At Krishna Denta Cure, the best dental hospital in Rajahmundry, our' =>
                        'At Krishna Denta Cure in Rajahmundry, the dentist can examine your gums, explain what the findings mean and show you how to clean the areas that need extra attention.',
                ],
                'promote' => ['h4', 'What Is Gum Treatment?'],
                'emptyHeading' => ['h4'],
                'emptyLink' => 'https://www.krishnadentacureclinic.com/',
            ],
            'te' => [
                'intro' => [
                    'మీ చిగుళ్లు ఆరోగ్యంగా ఉంటేనే మీ పళ్లు గట్టిగా',
                    '<p>బ్రష్ చేసేటప్పుడు రక్తం రావడం చిగుళ్ల వాపుకు తొలి సంకేతం కావచ్చు. ఇలా పదేపదే జరిగితే దంతవైద్యుడిని కలవండి. చిగుళ్లను పరీక్షించి సాధారణ క్లీనింగ్ సరిపోతుందా లేదా లోతుగా శుభ్రం చేయాలా అని వివరిస్తారు.</p> <p><a href="/teeth-cleaning-treatment-in-rajahmundry.php">స్కేలింగ్ ఎలా చేస్తారు</a></p>',
                ],
                'paragraphs' => [
                    'అస్సలు ఉండదు. అవసరమైతే మేము ఎనస్థీషియా ఇస్తాము,' =>
                        'చికిత్సను బట్టి అనుభూతి మారుతుంది. డీప్ క్లీనింగ్ కోసం స్థానిక మత్తు మందు ఇవ్వవచ్చు. తర్వాత కొంత నొప్పి లేదా సున్నితత్వం ఉండవచ్చు. ఎలా చూసుకోవాలో, ఎప్పుడు ఫోన్ చేయాలో అడగండి.',
                    'తొలి దశలో ఉంటే (Gingivitis) పూర్తిగా' =>
                        'తొలి దశలో చిగుళ్ల వాపు సరైన క్లీనింగ్, రోజువారీ శుభ్రతతో తగ్గవచ్చు. సమస్య ముదిరితే వాపును అదుపులో ఉంచి పళ్లకు ఆధారమైన కణజాలాన్ని కాపాడటానికి నిరంతర సంరక్షణ అవసరం.',
                ],
                'promote' => ['h3', 'చిగుళ్ల వ్యాధి లక్షణాలు ఎలా ఉంటాయి?'],
            ],
        ],
        56 => [
            'en' => [
                'intro' => [
                    'Bad breath—clinically known as halitosis—is more common than',
                    '<p>Bad breath that keeps returning can be linked to a coated tongue, dry mouth, gum disease or tooth decay. If it continues for a few weeks despite regular brushing and cleaning between teeth, arrange a dental check-up. Mention any bleeding gums or tooth pain.</p> <p><a href="/bad-breath-treatment-in-rajahmundry.php">How a dentist checks persistent bad breath</a></p>',
                ],
                'labels' => [
                    '📞 Call/WhatsApp: 0883-2467770 / 92466-58770' =>
                        '<p><a href="tel:+919246658770">Call +91 92466 58770</a> or <a href="https://wa.me/919246658770">message us on WhatsApp</a>.</p>',
                ],
                'paragraphs' => [
                    'Persistent bad breath, especially with bleeding gums, tooth' =>
                        '<p>Bleeding gums, tooth pain or loose teeth alongside bad breath are reasons to see a dentist. Read about our <a href="/bad-breath-treatment-in-rajahmundry.php">assessment for persistent bad breath</a>.</p>',
                    'We are trusted for providing the best bad breath treatment in Rajahmundry because we identify the root cause and provide long-lasting relief.' =>
                        '',
                    'Definitely—tongue cleaning removes most of the' =>
                        'Gently cleaning the tongue may help remove coating and reduce odour. Avoid scraping hard.',
                    'If the smell persists, consult the best' =>
                        'Mouthwash may mask odour briefly. Ask a dentist to check for dry mouth, decay or gum problems.',
                    'If bad breath persists despite good hygiene,' =>
                        'Book a check-up if the problem lasts a few weeks despite daily care. Seek advice sooner if you have sore gums, toothache or a loose tooth.',
                ],
                'range' => [
                    'from' => 'Why Krishna Denta Cure Stands Out',
                    'through' => 'Recognised as the best dental hospital',
                    'html' => '',
                ],
                'emptyLink' => 'https://krishnadentacureclinic.com/',
            ],
            'te' => [
                'intro' => [
                    'నోటి దుర్వాసన.. దీనినే మెడికల్ భాషలో',
                    '<p>నోటి దుర్వాసనకు నాలుకపై పూత, నోరు ఎండిపోవడం, చిగుళ్ల సమస్యలు లేదా పంటి పుచ్చు కారణం కావచ్చు. రోజూ బ్రష్ చేసి పళ్ల మధ్య శుభ్రం చేసినా కొన్ని వారాల పాటు సమస్య కొనసాగితే దంత పరీక్ష చేయించుకోండి. చిగుళ్ల నుంచి రక్తం వస్తే లేదా పంటి నొప్పి ఉంటే డాక్టర్‌కు చెప్పండి.</p> <p><a href="/bad-breath-treatment-in-rajahmundry.php">నోటి దుర్వాసనకు కారణాన్ని ఎలా పరీక్షిస్తారు?</a></p>',
                ],
                'labels' => [
                    '📞 Call/WhatsApp: 92466-58770' =>
                        '<p><a href="tel:+919246658770">కాల్ చేయండి +91 92466 58770</a> లేదా <a href="https://wa.me/919246658770">వాట్సాప్‌లో సందేశం పంపండి</a>.</p>',
                ],
                'range' => [
                    'from' => '🏆 కృష్ణ డెంటా క్యూర్ ఎందుకు బెస్ట్?',
                    'through' => 'రాజమండ్రిలో అత్యంత నమ్మకమైన డెంటల్ హాస్పిటల్',
                    'html' => '',
                ],
                'paragraphs' => [
                    'ఖచ్చితంగా! నోటి దుర్వాసన కలిగించే బ్యాక్టీరియా' =>
                        'నాలుకపై పూతను సున్నితంగా శుభ్రం చేస్తే నోటి దుర్వాసన కొంత తగ్గవచ్చు. గట్టిగా రుద్దవద్దు.',
                    'వాసన తగ్గడం లేదంటే లోపల ఏదైనా ఇన్ఫెక్షన్ ఉండే ఛాన్స్' =>
                        'మౌత్‌వాష్ కొంతసేపు వాసనను తగ్గించవచ్చు. సమస్య కొనసాగితే నోరు ఎండిపోవడం, పంటి పుచ్చు లేదా చిగుళ్ల సమస్యలు ఉన్నాయేమో డాక్టర్‌తో పరీక్ష చేయించుకోండి.',
                ],
                'promote' => ['h3', '🧐 అసలు నోటి దుర్వాసన ఎందుకు వస్తుంది?'],
            ],
        ],
        58 => [
            'en' => [
                'intro' => [
                    'Missing teeth can affect more than just your appearance—they',
                    '<p>A dental implant is a post placed in the jaw to support a replacement tooth. The visible part is usually a crown. Your dentist checks your gums, bone and general health before explaining the stages, healing time and alternatives.</p> <p><a href="/dental-implants-treatment-in-rajahmundry.php">Dental implant assessment and healing</a></p>',
                ],
                'paragraphs' => [
                    'No. The procedure is done under local anesthesia, making it' =>
                        'A local anaesthetic is often used to numb the area. You may feel pressure during treatment and soreness or swelling afterwards. Ask what to expect and when to contact the clinic.',
                    'With good oral hygiene and regular check-ups, implants can' =>
                        'An implant can last many years. Gum health, smoking, daily cleaning and follow-up care can affect how long it lasts. The crown or other parts may need repair or replacement over time.',
                    'Yes. Implants are permanent, stable, and natural-looking,' =>
                        'Implants can support a fixed tooth or help hold a denture in place. A removable denture can be suitable if you want to avoid surgery. Ask how each option affects eating, cleaning and follow-up visits.',
                    'Most healthy adults are eligible. We will evaluate your' =>
                        'A dentist checks your gums, jawbone, general health and medicines before recommending surgery. Some people need other dental care first. Ask about alternatives if an implant is unsuitable.',
                    'At Krishna Denta Cure, the best dental hospital in Rajahmundry, we' =>
                        'At Krishna Denta Cure in Rajahmundry, the implant consultation covers your dental history, the condition of your gums and bone, treatment options and follow-up care.',
                ],
                'emptyHeading' => ['h2'],
                'emptyLink' => 'http://www.krishnadentacureclinic.com/',
            ],
            'te' => [
                'intro' => [
                    'పళ్లు ఊడిపోవడం అనేది కేవలం లుక్ గురించి మాత్రమే',
                    '<p>దవడ ఎముకలో అమర్చే ఇంప్లాంట్ కృత్రిమ పంటికి ఆధారంగా ఉంటుంది. బయట కనిపించే భాగాన్ని సాధారణంగా క్రౌన్ అంటారు. చిగుళ్లు, ఎముక, ఆరోగ్య పరిస్థితిని పరిశీలించి చికిత్స దశలు, కోలుకునే సమయం, ఇతర మార్గాల గురించి వైద్యుడు వివరిస్తారు.</p> <p><a href="/dental-implants-treatment-in-rajahmundry.php">డెంటల్ ఇంప్లాంట్ పరీక్ష, చికిత్స దశలు</a></p>',
                ],
                'paragraphs' => [
                    'లేదు. లోకల్ అనస్థీషియా ఇవ్వడం వల్ల ఆపరేషన్' =>
                        'చికిత్స చేసే భాగం మొద్దుబారడానికి సాధారణంగా స్థానిక మత్తు మందు ఇస్తారు. చికిత్స సమయంలో ఒత్తిడి, తర్వాత నొప్పి లేదా వాపు అనిపించవచ్చు. ఎప్పుడు క్లినిక్‌ను సంప్రదించాలో ముందే అడగండి.',
                    'క్లీనింగ్‌ను బట్టి, రెగ్యులర్ చెకప్స్‌ను బట్టి' =>
                        'ఇంప్లాంట్ చాలా సంవత్సరాలు పనిచేయవచ్చు. చిగుళ్ల ఆరోగ్యం, ధూమపానం, రోజువారీ శుభ్రత, తదుపరి పరీక్షలు దాని మన్నికపై ప్రభావం చూపుతాయి. కాలక్రమంలో క్రౌన్ లేదా ఇతర భాగాలను సరిచేయాల్సి లేదా మార్చాల్సి రావచ్చు.',
                    'ఖచ్చితంగా! డెంచర్స్ కదులుతుంటాయి, కానీ' =>
                        'ఇంప్లాంట్‌పై స్థిరమైన పన్ను అమర్చవచ్చు లేదా డెంచర్‌కు అదనపు ఆధారం ఇవ్వవచ్చు. శస్త్రచికిత్స వద్దనుకుంటే తీసి పెట్టుకునే డెంచర్ అనుకూలంగా ఉండవచ్చు. నమలడం, శుభ్రం చేయడం, తదుపరి పరీక్షల గురించి అడగండి.',
                    'ఆరోగ్యంగా ఉన్న ఎవరైనా తీసుకోవచ్చు. మీ దవడ ఎముక' =>
                        'ఇంప్లాంట్ సూచించే ముందు డాక్టర్ మీ చిగుళ్లు, దవడ ఎముక, ఆరోగ్యం, వాడే మందుల గురించి పరిశీలిస్తారు. కొందరికి ముందుగా ఇతర దంత చికిత్స అవసరమవుతుంది. ఇంప్లాంట్ సరిపోకపోతే ఇతర మార్గాల గురించి అడగండి.',
                ],
                'promote' => ['h3', '🤔 డెంటల్ ఇంప్లాంట్స్ అంటే ఏమిటి?'],
            ],
        ],
        61 => [
            'en' => [
                'intro' => [
                    '27 years ago, oral health looked very different in rural and',
                    '<p>Dr. B. Suresh Kumar founded Krishna Denta Cure in Rajahmundry. This article follows the clinic from its early years to the idea behind Tooth Universe and explains how the range of dental services grew over time.</p> <p><a href="/doctors.php">Meet Dr. B. Suresh Kumar and the dental team</a></p>',
                ],
                'experience' => [
                    'Experience: With over 26 years of expertise, Dr. Kumar is one of the most respected dental professionals in Rajahmundry.',
                    '<li><strong>Experience</strong> — Dr. B. Suresh Kumar has 27+ years of experience in dentistry.</li>',
                ],
                'text' => [
                    'Absolutely. We provide advanced dental implant treatments in Rajahmundry, restoring missing teeth with long-lasting, natural-looking solutions. Our implant procedures are safe, effective, and performed using the latest technology for maximum comfort.' =>
                        'Yes. We offer dental implant consultations in Rajahmundry. A dentist can explain whether an implant is suitable for you, the possible risks and other ways to replace missing teeth.',
                    'Yes. Krishna Denta Cure incorporates modern laser technology for gum treatments, cavity removal, and soft tissue procedures. Laser dentistry ensures faster healing, minimal pain, and improved comfort for patients.' =>
                        'Yes. We use lasers for selected dental procedures. Ask your dentist whether a laser is suitable for you, what you may feel and how long recovery may take.',
                ],
                'paragraphs' => [
                    'Yes, our specialists perform root canal treatments (RCT) to' =>
                        'Yes. We offer root canal treatment to remove inflamed or infected tissue inside a tooth. Local anaesthetic helps numb the area. Tell the dentist if you feel discomfort during treatment.',
                    'Dr. Suresh Kumar\'s vision was simple yet profound – to' =>
                        'Dr. B. Suresh Kumar wanted people in and around Rajahmundry to have access to dental treatment closer to home.',
                    'This journey of growth is not just about a hospital –' =>
                        'As the clinic grew, the team expanded the range of care available to local families.',
                    'That is the vision of Tooth Universe – where Krishna' =>
                        'Tooth Universe brings the clinic’s dental services and oral care resources together.',
                    'Looking back, the journey from rural struggles and' =>
                        'The clinic’s story follows the changes in dental care available to families in and around Rajahmundry.',
                ],
                'emptyLink' => 'https://share.google/eHq1nlcyJlpVP517z',
            ],
            'te' => [
                'intro' => [
                    '27 ఏళ్ల క్రితం రాజమండ్రి చుట్టుపక్కల గ్రామాల్లో',
                    '<p>డాక్టర్ బి. సురేష్ కుమార్ రాజమండ్రిలో కృష్ణ డెంటా క్యూర్‌ను స్థాపించారు. క్లినిక్ ప్రారంభం నుంచి టూత్ యూనివర్స్ ఆవిర్భావం వరకు జరిగిన మార్పులు, అందుబాటులోకి వచ్చిన దంత సేవల గురించి ఈ వ్యాసంలో తెలుసుకోండి.</p> <p><a href="/doctors.php">డాక్టర్ బి. సురేష్ కుమార్, ఇతర దంత వైద్యుల పరిచయం</a></p>',
                ],
                'experience' => [
                    'అనుభవం: 26 ఏళ్లకు పైగా డెంటల్ ఫీల్డ్‌లో ఎక్స్‌పర్ట్.',
                    '<li><strong>అనుభవం</strong> — డాక్టర్ బి. సురేష్ కుమార్‌కు దంత వైద్యంలో 27+ సంవత్సరాల అనుభవం ఉంది.</li>',
                ],
                'text' => [
                    'ఖచ్చితంగా. పోయిన పళ్ల స్థానంలో నేచురల్ లుక్ ఇచ్చే అత్యాధునిక ఇంప్లాంట్ సర్జరీలు ఇక్కడ అందుబాటులో ఉన్నాయి.' =>
                        'అవును. రాజమండ్రిలో మా క్లినిక్‌లో దంతవైద్యులు ఇంప్లాంట్లు మీకు సరిపోతాయో లేదో పరిశీలించి, వాటి వల్ల కలిగే ప్రమాదాలు, పళ్లను భర్తీ చేసే ఇతర మార్గాల గురించి వివరిస్తారు.',
                    'అవును. గమ్ ట్రీట్‌మెంట్స్ మరియు క్యావిటీ రిమూవల్ కోసం లేజర్ టెక్నాలజీ వాడుతున్నాము, దీనివల్ల రక్తం రావడం తక్కువగా ఉంటుంది మరియు త్వరగా కోలుకుంటారు.' =>
                        'అవును. కొన్ని దంత చికిత్సల్లో లేజర్ వాడుతాం. మీకు ఇది సరిపోతుందా, చికిత్స సమయంలో ఎలా అనిపించవచ్చు, కోలుకోవడానికి ఎంత సమయం పట్టవచ్చు అనే విషయాలు దంతవైద్యులను అడగండి.',
                ],
                'paragraphs' => [
                    'లేదండి. మా దగ్గర ఉండే మోడ్రన్ టెక్నాలజీ వల్ల' =>
                        'చికిత్స చేసే భాగం మొద్దుబారడానికి స్థానిక మత్తు మందు ఇస్తారు. రూట్ కెనాల్ చికిత్సలో పంటి లోపల వాపు లేదా ఇన్ఫెక్షన్ ఉన్న కణజాలాన్ని తొలగిస్తారు. ఇబ్బందిగా అనిపిస్తే డాక్టర్‌కు చెప్పండి.',
                ],
                'promote' => ['h3', '👨‍⚕️ ఈ విజన్ వెనుక ఉన్న వ్యక్తి: డాక్టర్ బి. సురేష్ కుమార్'],
            ],
        ],
        63 => [
            'en' => [
                'intro' => [
                    'Your wedding day is one of the biggest moments of your life —',
                    '<p>Planning dental care before a wedding starts with an examination. Tell your dentist the wedding date and what you hope to change. Ask how many visits are needed and how much time to allow for healing or adjustments. <a href="/doctors.php">Dr. B. Suresh Kumar</a> discusses these choices in his wedding smile video.</p> <p><a href="/smile-makeover-treatment-in-rajahmundry.php">How to plan a smile makeover</a></p>',
                ],
                'paragraphs' => [
                    'Most procedures are painless and minimally invasive, allowing' =>
                        'The experience depends on the treatment. Ask about numbing, possible sensitivity and healing time before choosing a date close to your wedding.',
                ],
                'range' => [
                    'from' => '5. Where can I get the best wedding smile makeover in Rajahmundry?',
                    'through' => 'Visit Krishna Denta Cure, led by Dr. B. Suresh Kumar',
                    'html' => '<p><strong>5. Where can I discuss my wedding smile in Rajahmundry?</strong></p> <p><a href="/appointment.php">Book a visit at Krishna Denta Cure</a> and bring your wedding date and a list of concerns.</p>',
                ],
                'list' => [
                    'Run by Dr. B. Suresh Kumar (MDS, Orthodontics) with years of',
                    '<ul> <li>Discuss your plans with the dental team in Rajahmundry.</li> <li>Ask whether <a href="/teeth-cleaning-treatment-in-rajahmundry.php">professional cleaning</a> would address surface stains.</li> <li>Check whether treatment and follow-up visits fit your wedding date.</li> </ul>',
                ],
                'promote' => ['h3', '🦷 The Common Mistake Many Couples Make'],
                'emptyHeading' => ['h3', 'h2'],
                'emptyLink' => 'teeth-cleaning-treatment-in-rajahmundry.php',
            ],
            'te' => [
                'intro' => [
                    'మీ పెళ్లి రోజు మీ జీవితంలోనే అత్యంత ముఖ్యమైన',
                    '<p>పెళ్లికి ముందు దంత చికిత్స గురించి ఆలోచిస్తే ముందుగా పరీక్ష చేయించుకోండి. పెళ్లి తేదీ, మీరు కోరుకునే మార్పు డాక్టర్‌కు చెప్పండి. ఎన్ని సార్లు రావాలి, కోలుకోవడానికి ఎంత సమయం పడుతుంది అని అడగండి. <a href="/doctors.php">డాక్టర్ బి. సురేష్ కుమార్</a> తన వీడియోలో ఈ విషయాలు వివరిస్తారు.</p> <p><a href="/smile-makeover-treatment-in-rajahmundry.php">స్మైల్ మేకోవర్ కోసం ఎలా ప్లాన్ చేసుకోవాలి?</a></p>',
                ],
                'paragraphs' => [
                    'చాలా వరకు ప్రొసీజర్స్ పెయిన్‌లెస్ (నొప్పి' =>
                        'చికిత్సను బట్టి నొప్పి, సున్నితత్వం మారవచ్చు. పెళ్లి తేదీకి దగ్గరగా చికిత్స నిర్ణయించే ముందు మత్తు మందు, సున్నితత్వం, కోలుకోవడానికి పట్టే సమయం గురించి అడగండి.',
                ],
                'range' => [
                    'from' => 'రాజమండ్రిలో బెస్ట్ వెడ్డింగ్ స్మైల్ మేక్ఓవర్ ఎక్కడ దొరుకుతుంది?',
                    'through' => 'డాక్టర్ బి. సురేష్ కుమార్ గారి ఆధ్వర్యంలోని కృష్ణ డెంటా క్యూర్',
                    'html' => '<p><strong>రాజమండ్రిలో నా పెళ్లికి ముందు దంత చికిత్స గురించి ఎక్కడ అడగవచ్చు?</strong></p> <p><a href="/appointment.php">కృష్ణ డెంటా క్యూర్‌లో అపాయింట్‌మెంట్ తీసుకోండి</a>. పెళ్లి తేదీ, మీ సందేహాలు డాక్టర్‌కు చెప్పండి.</p>',
                ],
                'promote' => ['h3', '🦷 పెళ్లి కూతుళ్లు, పెళ్లి కొడుకులు చేసే కామన్ మిస్టేక్'],
            ],
        ],
        68 => [
            'en' => [
                'intro' => [
                    'Losing a tooth in an accident may not feel serious at first',
                    '<p>If a tooth has just been knocked out, get emergency dental care immediately. Never put a baby tooth back. Hold a permanent tooth by the white crown, away from the root. If you cannot put it back easily, keep it in milk and take it to the dentist. If unsure which type it is, keep it in milk and seek urgent help.</p> <p><a href="/fullblog.php?id=73">After urgent care, learn how a missing tooth affects your bite</a></p>',
                ],
                'range' => [
                    'from' => 'Some temporary fixes only hide the gap. They do not stop bone loss',
                    'through' => 'A tooth lost in an accident is not just a cosmetic issue. Ignoring it',
                    'html' => '<h2>What happens after emergency care?</h2> <p>If the tooth cannot be saved, your dentist will check healing, your bite and the nearby teeth. A bridge, a removable denture or an implant may be considered. The choice and timing depend on your age, jaw development and oral health.</p> <p><a href="/dental-implants-treatment-in-rajahmundry.php">How an implant assessment works</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'ప్రమాదంలో పన్ను ఊడిపోయినప్పుడు, నొప్పి లేకపోతే',
                    '<p>పన్ను ఇప్పుడే ఊడిపోతే వెంటనే అత్యవసర దంత చికిత్స పొందండి. పాలపంటిని తిరిగి పెట్టవద్దు. శాశ్వత పంటి వేరును తాకకుండా తెల్లటి పైభాగాన్ని పట్టుకోండి. సులభంగా తిరిగి పెట్టలేకపోయినా, అది ఏ రకం పంటో తెలియకపోయినా పాలలో ఉంచి వెంటనే డాక్టర్ దగ్గరకు తీసుకెళ్లండి.</p> <p><a href="/fullblog.php?id=73">అత్యవసర చికిత్స తర్వాత పన్ను లేకపోతే కలిగే ప్రభావాలు తెలుసుకోండి</a></p>',
                ],
                'range' => [
                    'from' => 'పరిష్కారం ఏంటి?',
                    'before' => 'ముందే జాగ్రత్త పడండి:',
                    'html' => '<h2>అత్యవసర చికిత్స తర్వాత ఏం చేయాలి?</h2> <p>పంటిని కాపాడటం సాధ్యం కాకపోతే గాయం ఎలా మానుతోంది, పక్క పళ్లు ఎలా ఉన్నాయి, పళ్లు ఎలా కలుస్తున్నాయి అని డాక్టర్ పరిశీలిస్తారు. వయసు, దవడ పెరుగుదల, నోటి ఆరోగ్యాన్ని బట్టి బ్రిడ్జి, తీసి పెట్టుకునే డెంచర్ లేదా ఇంప్లాంట్ గురించి చర్చించవచ్చు.</p> <p><a href="/dental-implants-treatment-in-rajahmundry.php">ఇంప్లాంట్‌కు ముందు ఏం పరీక్షిస్తారు?</a></p>',
                ],
                'promote' => ['h3', 'పన్ను లేకపోతే ఏం జరుగుతుంది?'],
            ],
        ],
        71 => [
            'en' => [
                'intro' => [
                    'Do your teeth still look yellow even after brushing twice a',
                    '<p>Brushing removes plaque, but it cannot change the natural colour inside a tooth. Teeth may still look yellow because of surface stains, tartar or the shade of the dentine under the enamel. A dental examination helps identify the cause.</p> <p><a href="/tooth-stains-causes-types">Common causes of tooth discolouration</a></p>',
                ],
                'text' => [
                    'Professional whitening is a safe cosmetic treatment when performed by a dentist.' =>
                        'Before whitening, a dentist can check your teeth and gums and discuss any sensitivity you already have.',
                    'Safe, dentist-controlled treatment' =>
                        'Supervision by a dentist',
                    'Patients receive a proper dental examination before treatment to ensure safe and effective results.' =>
                        'At your visit, the dentist will examine your teeth and explain what changes in colour you can expect.',
                    'Book a consultation to learn about safe teeth whitening options for a brighter smile.' =>
                        'Book a consultation to discuss the cause of the stains and whether whitening could help.',
                    'Is teeth whitening safe?' =>
                        'Is teeth whitening suitable for everyone?',
                    'Yes. Professional teeth whitening is safe when performed by an experienced dentist.' =>
                        'A dentist can check your teeth and gums and explain whether whitening is suitable for you.',
                    'Does whitening damage enamel?' =>
                        'What side effects can whitening cause?',
                    'No. Dentist-supervised whitening does not damage tooth enamel.' =>
                        'Some people notice temporary tooth sensitivity or sore gums. Ask your dentist what to do if this happens.',
                    'Who offers the best teeth whitening in Rajahmundry?' =>
                        'Where can I discuss whitening in Rajahmundry?',
                    'Clinics with experienced cosmetic dentists and proper safety protocols are ideal. Krishna Denta Cure is trusted by many local patients for teeth whitening.' =>
                        'At Krishna Denta Cure in Devi Chowk, a dentist can check the cause of discolouration and discuss your options.',
                ],
                'emptyHeading' => ['h2'],
            ],
            'te' => [
                'intro' => [
                    'మనం రోజూ బ్రష్ చేసినా పళ్లు పచ్చగా ఉండటానికి',
                    '<p>బ్రష్ చేస్తే పాచి తొలగుతుంది. పంటి సహజ రంగు మాత్రం మారదు. పైపొరపై మరకలు, గార లేదా ఎనామెల్ కింద ఉన్న డెంటిన్ రంగు వల్ల పళ్లు పసుపుగా కనిపించవచ్చు. కారణం తెలుసుకోవడానికి దంత పరీక్ష ఉపయోగపడుతుంది.</p> <p><a href="/tooth-stains-causes-types">పళ్ల రంగు మారడానికి సాధారణ కారణాలు</a></p>',
                ],
                'text' => [
                    'డాక్టర్ పర్యవేక్షణలో జరుగుతుంది కాబట్టి సురక్షితం.' =>
                        'దంతవైద్యుల పర్యవేక్షణలో చికిత్స జరుగుతుంది.',
                    '1. టీత్ వైటనింగ్ సురక్షితమేనా? (Is it safe?)' =>
                        '1. పళ్లు తెల్లబడే చికిత్స అందరికీ సరిపోతుందా?',
                    'అవును. అనుభవజ్ఞుడైన డెంటిస్ట్ పర్యవేక్షణలో చేయించుకునే ప్రొఫెషనల్ టీత్ వైటనింగ్ పద్ధతి పూర్తిగా సురక్షితమైనది.' =>
                        'మీ పళ్లు, చిగుళ్లు పరీక్షించిన తర్వాత ఈ చికిత్స మీకు సరిపోతుందో లేదో దంతవైద్యులు వివరిస్తారు.',
                    '3. వైటనింగ్ వల్ల పంటి పైపొర (Enamel) దెబ్బతింటుందా?' =>
                        '3. ఈ చికిత్స వల్ల ఎలాంటి ఇబ్బందులు రావచ్చు?',
                    'లేదు. డాక్టర్ల పర్యవేక్షణలో చేసే ఈ చికిత్స వల్ల పంటి ఎనామిల్‌కు ఎటువంటి నష్టం వాటిల్లదు.' =>
                        'కొందరికి తాత్కాలికంగా పళ్లు జివ్వుమనవచ్చు లేదా చిగుళ్లు నొప్పిగా అనిపించవచ్చు. అలా అయితే ఏం చేయాలో దంతవైద్యులను అడగండి.',
                    '4. రాజమండ్రిలో బెస్ట్ టీత్ వైటనింగ్ ఎక్కడ దొరుకుతుంది?' =>
                        '4. రాజమండ్రిలో పళ్లు తెల్లబడే చికిత్స గురించి ఎక్కడ అడగవచ్చు?',
                    'అనుభవం ఉన్న కాస్మెటిక్ డెంటిస్టులు మరియు నాణ్యమైన చికిత్స అందించే క్లినిక్‌లు దీనికి ఉత్తమం. రాజమండ్రిలో చాలా మంది పేషెంట్లు నమ్మే క్లినిక్‌లలో కృష్ణా డెంటా క్యూర్ ఒకటి.' =>
                        'దేవీ చౌక్‌లోని కృష్ణా డెంటా క్యూర్‌లో దంతవైద్యులు పళ్ల రంగు ఎందుకు మారిందో పరిశీలించి, మీకు సరిపడే చికిత్సలను వివరిస్తారు.',
                ],
            ],
        ],
        72 => [
            'en' => [
                'intro' => [
                    'Many adults notice their teeth slowly changing over time',
                    '<p>Adults can consider clear aligners for some spacing, crowding and bite problems. The choice depends on gum health, the movements needed and whether you can wear the trays consistently. Fixed braces may be a better fit for certain movements.</p> <p><a href="/orthodontic-treatment-in-rajahmundry.php">Compare braces and aligners</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'వయస్సు పెరుగుతున్న కొద్దీ చాలా మందిలో పళ్లు',
                    '<p>పళ్ల మధ్య ఖాళీలు, ఒకదానిపై మరొకటి ఉన్న పళ్లు లేదా పళ్లు సరిగా కలవకపోవడం వంటి కొన్ని సమస్యలకు పెద్దవారు క్లియర్ అలైనర్లు పరిశీలించవచ్చు. చిగుళ్ల ఆరోగ్యం, పళ్లు కదలాల్సిన తీరును బట్టి కొందరికి బ్రేసెస్ అనుకూలంగా ఉండవచ్చు.</p> <p><a href="/orthodontic-treatment-in-rajahmundry.php">బ్రేసెస్, అలైనర్ల మధ్య తేడాలు</a></p>',
                ],
                'promote' => ['h3', 'ఆధునిక పరిష్కారం: క్లియర్ అలైనర్స్ (Clear Aligners)'],
            ],
        ],
        73 => [
            'en' => [
                'intro' => [
                    'Many people ignore a missing tooth because it does not always',
                    '<p>A gap left by a missing tooth can change how you chew. Nearby teeth may shift and the bone in that area may shrink over time. A dentist can check your bite and discuss a bridge, a denture or an implant if replacement is appropriate.</p> <p><a href="/dental-crown-bridge-treatment-in-rajahmundry.php">When a dental bridge can fill a gap</a></p>',
                ],
                'promote' => ['h3', 'Tooth Loss Affects the Jawbone'],
            ],
            'te' => [
                'intro' => [
                    'చాలా మందికి పన్ను ఊడిపోయినప్పుడు నొప్పి లేకపోతే',
                    '<p>పన్ను పోయిన చోట ఖాళీ వల్ల ఆహారం నమిలే తీరు మారవచ్చు. పక్క పళ్లు కదలవచ్చు. కాలక్రమంలో అక్కడి ఎముక తగ్గవచ్చు. డాక్టర్ మీ పళ్ల అమరికను పరిశీలించి అవసరమైతే బ్రిడ్జి, డెంచర్ లేదా ఇంప్లాంట్ గురించి వివరిస్తారు.</p> <p><a href="/dental-crown-bridge-treatment-in-rajahmundry.php">పన్ను లేని చోట బ్రిడ్జి ఎప్పుడు ఉపయోగపడుతుంది?</a></p>',
                ],
            ],
        ],
        75 => [
            'en' => [
                'intro' => [
                    'One day, a patient looked at me and said, “I always see',
                    '<p>Veneers cover the front of teeth and can change their appearance. Before deciding, ask how much enamel would be removed, how long the veneers may last and whether bonding or whitening could address your concern. A photograph alone cannot tell you which treatment someone had.</p> <p><a href="/dental-veneers-treatment-in-rajahmundry.php">What to ask at a veneers consultation</a></p>',
                ],
                'paragraphs' => [
                    'Perfect smiles are rarely natural. Most of them are carefully' =>
                        'A photograph does not show whether someone has had dental treatment. Veneers are one option for changing the appearance of a tooth.',
                ],
                'labels' => [
                    'The Truth Behind “Celebrity” Smiles' =>
                        '<h2>What can veneers change?</h2>',
                    'Are Veneers the Right Choice for You?' =>
                        '<h2>Are veneers the right choice for you?</h2>',
                ],
            ],
            'te' => [
                'intro' => [
                    'ఒకరోజు ఒక పేషెంట్ నన్ను అడిగారు, "డాక్టర్,',
                    '<p>వీనియర్లు పళ్ల ముందు భాగాన్ని కప్పి వాటి ఆకారం లేదా రంగు మారినట్టు కనిపించేలా చేస్తాయి. ఎనామెల్ ఎంత తీస్తారు, వీనియర్లు ఎంతకాలం ఉంటాయి, బాండింగ్ లేదా వైటనింగ్ సరిపోతుందా అని ముందే అడగండి. ఫొటో చూసి ఒకరు ఏ చికిత్స చేయించుకున్నారో చెప్పలేం.</p> <p><a href="/dental-veneers-treatment-in-rajahmundry.php">వీనియర్ల గురించి డాక్టర్‌ను ఏమి అడగాలి?</a></p>',
                ],
                'paragraphs' => [
                    'చాలామంది సెలబ్రిటీల నవ్వు వెనుక ఉన్నది' =>
                        'ఫొటో చూసి ఎలాంటి దంత చికిత్స చేయించుకున్నారో చెప్పలేం. వీనియర్లు పళ్ల ముందు భాగాన్ని కప్పే పలుచని పొరలు. వీటితో పళ్ల రూపం మారవచ్చు.',
                ],
                'promote' => ['h3', '✨ ఆ అందమైన నవ్వు వెనుక ఉన్న రహస్యం: "డెంటల్ వీనియర్స్" (Dental Veneers)'],
            ],
        ],
        78 => [
            'en' => [
                'intro' => [
                    'Last Sunday, Ramesh sat with his friends, a hot plate of',
                    '<p>Remove clear aligners before eating and before drinking anything except plain water. Store them in their case during meals. Clean your teeth and trays before putting them back in, and follow the wear schedule your orthodontist has given you.</p> <p><a href="/7-things-you-must-know-before-starting-invisalign">Seven things to know before your first tray</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'పోయిన ఆదివారం రమేష్ తన ఫ్రెండ్స్‌తో కలిసి',
                    '<p>భోజనం చేసే ముందు, సాధారణ నీరు తప్ప ఇతర పానీయాలు తాగే ముందు క్లియర్ అలైనర్లు తీసి పెట్టెలో ఉంచండి. తిరిగి పెట్టుకునే ముందు పళ్లు, ట్రేలు శుభ్రం చేసుకోండి. వైద్యుడు సూచించిన సమయం మేరకు అలైనర్లు ధరించండి.</p> <p><a href="/7-things-you-must-know-before-starting-invisalign">మొదటి ట్రే వాడే ముందు తెలుసుకోవాల్సిన ఏడు విషయాలు</a></p>',
                ],
                'promote' => ['h3', 'పళ్ళు సర్దుకోవడానికి అందరూ ఎందుకు ఆలస్యం చేస్తారు?'],
            ],
        ],
        82 => [
            'en' => [
                'intro' => [
                    'Meet Alex. Whether he\'s working under pressure, driving, or',
                    '<p>If your jaw aches or feels tired after chewing gum, take a break from chewing it. If the pain keeps returning or opening your mouth becomes difficult, ask a dentist to check your jaw. Sugar-free gum does not replace brushing and cleaning between your teeth.</p> <p><a href="/contact.php">Contact the clinic about jaw pain</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'కలుసుకోండి అలెక్స్‌ని. వర్క్ ప్రెజర్ ఉన్నా,',
                    '<p>చూయింగ్ గమ్ నమిలిన తర్వాత దవడ నొప్పిగా లేదా అలసటగా అనిపిస్తే కొంతకాలం నమలడం ఆపండి. నొప్పి మళ్లీ వస్తున్నా, నోరు తెరవడం కష్టంగా ఉన్నా డాక్టర్‌ను కలవండి. షుగర్ ఫ్రీ గమ్ నమిలినా రోజూ బ్రష్ చేసి పళ్ల మధ్య శుభ్రం చేసుకోవాలి.</p> <p><a href="/contact.php">దవడ నొప్పి గురించి క్లినిక్‌ను సంప్రదించండి</a></p>',
                ],
                'promote' => ['h3', '1. దవడ నొప్పులు మరియు TMJ సమస్యలు'],
            ],
        ],
        83 => [
            'en' => [
                'intro' => [
                    'Most people are confident about their brushing routine. After',
                    '<p>Both manual and electric toothbrushes can clean well. Choose a soft brush that reaches your back teeth and feels easy to control. Brush gently with fluoride toothpaste for two minutes twice a day, paying attention to the gumline. Clean between your teeth daily.</p> <p><a href="/fullblog.php?id=54">Why gums sometimes bleed during brushing</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'మనం చిన్నప్పటి నుండి రోజూ చేసే పనుల్లో బ్రషింగ్',
                    '<p>సాధారణ బ్రష్‌తోనూ, ఎలక్ట్రిక్ బ్రష్‌తోనూ పళ్లు శుభ్రం చేసుకోవచ్చు. వెనుక పళ్ల వరకు చేరే మృదువైన బ్రష్ ఎంచుకోండి. ఫ్లోరైడ్ పేస్ట్‌తో రోజుకు రెండుసార్లు రెండు నిమిషాల పాటు చిగుళ్ల అంచుల దగ్గర కూడా సున్నితంగా బ్రష్ చేయండి. రోజూ పళ్ల మధ్య శుభ్రం చేసుకోండి.</p> <p><a href="/fullblog.php?id=54">బ్రష్ చేసేటప్పుడు చిగుళ్ల నుంచి రక్తం ఎందుకు వస్తుంది?</a></p>',
                ],
                'promote' => ['h3', 'టూత్‌బ్రష్ కూడా క్లీన్ చేయలేని "దాగి ఉన్న స్థలాలు"'],
            ],
        ],
        84 => [
            'en' => [
                'intro' => [
                    'Does the thought of visiting the dentist make you nervous?',
                    '<p>If you feel nervous about a dental visit, tell the team what worries you before treatment starts. Ask to see the instruments, agree on a signal for breaks and discuss how discomfort will be managed. A scanner or laser is useful only for certain procedures.</p> <p><a href="/sedation-dentistry">How conscious sedation works</a></p>',
                ],
                'range' => [
                    'from' => 'Laser Dentistry: Making Treatments Virtually Painless',
                    'before' => 'Why Advanced Dental Technology Matters',
                    'html' => '<h2>When might a dentist use a laser?</h2> <p>A laser may be an option for certain procedures on gum tissue. The choice depends on the area being treated and your oral health. Ask what you may feel, whether local anaesthetic is needed and what other methods are available.</p>',
                ],
                'paragraphs' => [
                    'At Krishna Denta Cure, we combine advanced digital dentistry, laser' =>
                        '<p>Tell us what made a past visit uncomfortable. You can <a href="/contact.php">ask about your visit</a> before booking and agree on a signal to pause during treatment.</p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'డాక్టర్ దగ్గరకు వెళ్ళాలి, పంటి చికిత్స',
                    '<p>దంత చికిత్స అంటే భయంగా ఉంటే మీకు ఏ విషయం ఆందోళన కలిగిస్తుందో ముందే చెప్పండి. విరామం కావాలంటే ఏ సంకేతం ఇవ్వాలో, నొప్పిని ఎలా తగ్గించవచ్చో వైద్యుడితో మాట్లాడండి. స్కానర్ లేదా లేజర్ ఉపయోగం చికిత్సను బట్టి మారుతుంది.</p> <p><a href="/sedation-dentistry">కాన్షియస్ సెడేషన్ ఎలా పనిచేస్తుంది</a></p>',
                ],
                'range' => [
                    'from' => '3. లేజర్ డెంటస్ట్రీ: నొప్పి లేని చికిత్సలు!',
                    'before' => 'అడ్వాన్స్డ్ డెంటల్ టెక్నాలజీ ఎందుకు ముఖ్యం?',
                    'html' => '<h2>3. లేజర్ ఎప్పుడు ఉపయోగిస్తారు?</h2> <p>కొన్ని చిగుళ్ల చికిత్సల్లో లేజర్ ఉపయోగించవచ్చు. చికిత్స చేసే భాగం, మీ నోటి ఆరోగ్యాన్ని బట్టి డాక్టర్ నిర్ణయిస్తారు. చికిత్స సమయంలో ఎలా అనిపించవచ్చు, స్థానిక మత్తు మందు అవసరమా, ఇతర పద్ధతులు ఏమున్నాయో అడగండి.</p>',
                ],
                'paragraphs' => [
                    'Krishna Denta Cure లో మేము అడ్వాన్స్డ్ డిజిటల్ డెంటస్ట్రీ, లేజర్' =>
                        'గతంలో దంత చికిత్స సమయంలో ఇబ్బంది కలిగితే ముందే మాకు చెప్పండి. అవసరమైతే చికిత్స కాసేపు ఆపడానికి ఒక సంకేతాన్ని డాక్టర్‌తో కలిసి నిర్ణయించుకోండి.',
                ],
                'promote' => ['h3', '1. డిజిటల్ ఎక్స్-రేలు: వేగవంతమైన, సురక్షితమైన & ఖచ్చితమైన డయాగ్నోసిస్'],
            ],
        ],
        85 => [
            'en' => [
                'intro' => [
                    'Most parents notice when their child loses a baby tooth or',
                    '<p>An orthodontic check can help when a child struggles to bite, has crowded teeth or has a habit that may affect jaw development. The orthodontist may suggest watching how the teeth develop before deciding on braces. Here are three signs to discuss with your dentist.</p> <p><a href="/doctors.php">Meet the orthodontist and dental team</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'పిల్లల్లో పాలుపళ్ళు ఊడిపోవడం, కొత్త పళ్ళు రావడం',
                    '<p>పిల్లలు కొరకడానికి ఇబ్బంది పడినా, పళ్లు వంకరగా వస్తున్నా లేదా దవడ పెరుగుదలపై ప్రభావం చూపే అలవాటు ఉన్నా ఆర్థోడాంటిస్ట్ సలహా తీసుకోవచ్చు. పరీక్ష చేయిస్తే వెంటనే బ్రేసెస్ పెట్టాలనే అవసరం లేదు. ఈ మూడు లక్షణాల గురించి అడగండి.</p> <p><a href="/doctors.php">ఆర్థోడాంటిస్ట్ మరియు దంత వైద్య బృందం</a></p>',
                ],
                'promote' => ['h3', '1. 4 ఏళ్ళు దాటినా బొటనవేలు చీకడం (Thumb Sucking)'],
            ],
        ],
        86 => [
            'en' => [
                'intro' => [
                    'Have you been postponing a dental appointment because the',
                    '<p>Conscious sedation can help you feel calmer while you stay awake and able to respond. It does not numb a tooth. Your dentist may also use a local anaesthetic. Ask what preparation, escort and travel arrangements your type of sedation requires.</p> <p><a href="/painless-dentistry">Other ways to manage dental anxiety</a></p>',
                ],
                'range' => [
                    'from' => 'What is Conscious Sedation?',
                    'before' => 'Experience Comfortable Dental Care in Rajahmundry',
                    'html' => '<h2>What does conscious sedation feel like?</h2> <p>It can help you relax while you stay awake and able to respond. A local anaesthetic may still be needed to numb the area.</p> <h2>Is it suitable for me?</h2> <p>Your dentist will review your health, medicines and treatment before discussing options and risks. Some methods can make you drowsy. Ask about eating, travel, driving and whether you need an escort. Follow the instructions for your specific method.</p>',
                ],
                'paragraphs' => [
                    'At Krishna Denta Cure, we combine advanced technology, modern' =>
                        '<p>Before booking, <a href="/contact.php">tell us about your dental anxiety</a>. Ask which options are available for your procedure and what preparation each involves.</p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'ఇంజెక్షన్లు, డ్రిల్లింగ్ శబ్దాలు లేదా డెంటల్',
                    '<p>కాన్షియస్ సెడేషన్ సమయంలో మీరు మెలకువగా ఉండి మాట్లాడగలుగుతారు. ఇది భయాన్ని తగ్గించవచ్చు. పంటి దగ్గర నొప్పి తెలియకుండా స్థానిక మత్తుమందు కూడా అవసరం కావచ్చు. ముందస్తు జాగ్రత్తలు, ఇంటికి వెళ్లేటప్పుడు తోడు అవసరమా అనే విషయాలు వైద్యుడిని అడగండి.</p> <p><a href="/painless-dentistry">దంత చికిత్సపై భయాన్ని తగ్గించే ఇతర మార్గాలు</a></p>',
                ],
                'range' => [
                    'from' => 'కాన్షియస్ సెడేషన్ అంటే ఏమిటి?',
                    'before' => 'రాజమండ్రిలో స్ట్రెస్-ఫ్రీ డెంటల్ కేర్‌ను ఎక్స్‌పీరియన్స్ చేయండి',
                    'html' => '<h2>కాన్షియస్ సెడేషన్ ఎలా పనిచేస్తుంది?</h2> <p>మెలకువగా ఉండి మాట్లాడగలిగే స్థితిలోనే ఆందోళన తగ్గవచ్చు. చికిత్స చేసే భాగం మొద్దుబారడానికి స్థానిక మత్తు మందు కూడా అవసరం కావచ్చు.</p> <h2>ఇది నాకు సరిపోతుందా?</h2> <p>మీ ఆరోగ్యం, వాడుతున్న మందులు, చికిత్స వివరాలు చూసి డాక్టర్ పద్ధతులు, ప్రమాదాలు వివరిస్తారు. కొన్ని పద్ధతుల్లో మగత రావచ్చు. భోజనం, ప్రయాణం, డ్రైవింగ్, తోడుగా ఎవరైనా రావాలా అనే విషయాలు ముందే అడిగి డాక్టర్ సూచనలు పాటించండి.</p>',
                ],
                'paragraphs' => [
                    'Krishna Denta Cure లో మేము అడ్వాన్స్డ్ టెక్నాలజీ, మోడ్రన్' =>
                        '<p>అపాయింట్‌మెంట్ తీసుకునే ముందు <a href="/contact.php">మీ ఆందోళన గురించి మాకు చెప్పండి</a>. మీ చికిత్సకు అందుబాటులో ఉన్న పద్ధతులు, వాటికి ఎలా సిద్ధం కావాలో అడగండి.</p>',
                ],
                'promote' => ['h3', 'అసలు డెంటల్ ట్రీట్‌మెంట్ అంటే ఎందుకు భయం?'],
            ],
        ],
        87 => [
            'en' => [
                'intro' => [
                    'Have you noticed your teeth becoming yellow, brown, or darker',
                    '<p>Tea, coffee and tobacco can leave surface stains. A dark spot on one tooth may have another cause, including decay. If a mark is new, changing or painful, get it checked before trying to whiten your teeth.</p> <p><a href="/teeth-cleaning-vs-teeth-whitening">How cleaning and whitening differ</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'మీ దంతాలు కాలక్రమేణా పసుపు, గోధుమ లేదా నల్లగా',
                    '<p>టీ, కాఫీ, పొగాకు వల్ల పళ్లపై మరకలు పడవచ్చు. ఒక్క పంటిపైనే నల్లటి మచ్చ ఉంటే పుచ్చు వంటి ఇతర కారణాలు ఉండవచ్చు. కొత్త మచ్చ కనిపించినా, అది మారుతున్నా, నొప్పి ఉన్నా వైటనింగ్ చేయించుకునే ముందు పరీక్ష చేయించుకోండి.</p> <p><a href="/teeth-cleaning-vs-teeth-whitening">క్లీనింగ్, వైటనింగ్ మధ్య తేడా ఏమిటి?</a></p>',
                ],
            ],
        ],
        88 => [
            'en' => [
                'intro' => [
                    'Need a dental crown but don\'t want to wait several days for',
                    '<p>A same-day zirconia crown involves preparing and scanning the tooth, designing the crown, making it and checking the fit. A two-hour visit may be possible in selected cases. Your dentist can confirm the schedule after examining the tooth.</p> <p><a href="/one-day-root-canal-and-crown-treatment">When a root canal and crown can share a visit</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'పళ్లు విరిగిపోయినా, తీవ్రంగా దెబ్బతిన్నా లేదా',
                    '<p>ఒకే రోజులో జిర్కోనియా క్రౌన్ అమర్చాలంటే పంటిని సిద్ధం చేసి స్కాన్ తీసి, క్రౌన్ తయారు చేసి సరిగ్గా సరిపోతుందో చూడాలి. కొన్ని సందర్భాల్లో రెండు గంటల్లో పూర్తి కావచ్చు. పరీక్ష తర్వాతే ఎంత సమయం పడుతుందో వైద్యుడు చెప్పగలరు.</p> <p><a href="/one-day-root-canal-and-crown-treatment">రూట్ కెనాల్, క్రౌన్ ఒకే రోజున ఎప్పుడు సాధ్యం</a></p>',
                ],
            ],
        ],
        89 => [
            'en' => [
                'intro' => [
                    'A persistent toothache can turn an ordinary day into a',
                    '<p>A root canal and a crown can sometimes be completed in one visit. The decision depends on the condition of the tooth, whether the canals can be treated fully and whether the crown can be made and fitted that day. The steps below show how one visit may work.</p> <p><a href="/2-hour-zirconia-crowns-at-krishna-denta-cure">How a same-day crown is made</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'తీవ్రమైన పంటి నొప్పి ఒక సాధారణ రోజును కూడా ఎంతో',
                    '<p>కొన్ని సందర్భాల్లో రూట్ కెనాల్ చికిత్స చేసి అదే రోజు క్రౌన్ అమర్చవచ్చు. పంటి పరిస్థితి, చికిత్స పూర్తయ్యే అవకాశం, ఆ రోజే క్రౌన్ తయారు చేసి అమర్చగలమా అనే అంశాలపై అది ఆధారపడి ఉంటుంది. కింద ఒక ఉదాహరణ ఉంది.</p> <p><a href="/2-hour-zirconia-crowns-at-krishna-denta-cure">ఒకే రోజులో క్రౌన్ ఎలా తయారు చేస్తారు</a></p>',
                ],
            ],
        ],
        90 => [
            'en' => [
                'intro' => [
                    'Have you ever had your teeth professionally cleaned, looked',
                    '<p>Cleaning removes plaque, tartar and some surface stains. Whitening changes the shade of natural teeth. If your teeth still look yellow after a cleaning, a dentist can check whether the colour comes from the surface or from within the tooth.</p> <p><a href="/tooth-stains-causes-types">What causes yellow and brown stains?</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'మీరు ఎప్పుడైనా డెంటల్ క్లినిక్‌లో ప్రొఫెషనల్‌గా',
                    '<p>క్లీనింగ్ వల్ల పళ్లపై పేరుకున్న పాచి, గట్టి గార, కొన్ని మరకలు తొలగుతాయి. వైటనింగ్ సహజ పళ్ల రంగును తేలికపరుస్తుంది. క్లీనింగ్ తర్వాత కూడా పళ్లు పసుపుగా కనిపిస్తే దానికి కారణం పైన ఉన్న మరకలా, పంటి లోపలి రంగా అని డాక్టర్ పరీక్షిస్తారు.</p> <p><a href="/tooth-stains-causes-types">పళ్లపై పసుపు, గోధుమ రంగు మరకలు ఎందుకు వస్తాయి?</a></p>',
                ],
                'heading' => ['ప్రొఫెషనల్ టీ teeth Cleaning ఏం చేస్తుంది?', 'ప్రొఫెషనల్ క్లీనింగ్ వల్ల ఏం మారుతుంది?'],
            ],
        ],
        91 => [
            'en' => [
                'intro' => [
                    'Clear aligners have changed the way many people approach',
                    '<p>Before starting Invisalign, ask which tooth movements are planned, how long to wear each tray and what to do if a tray stops fitting. These seven points cover daily wear, meals, attachments and retainers so you can decide whether the routine suits you.</p> <p><a href="/invisalign-aligners-treatment-in-rajahmundry.php">What a clear aligner assessment covers</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'పళ్లను సరిచేయడానికి సంప్రదాయ మెటల్ బ్రేసెస్‌కు',
                    '<p>ఇన్విజలైన్ ప్రారంభించే ముందు పళ్లు ఎలా కదలాలి, ఒక్కో ట్రే ఎంతకాలం వాడాలి, ట్రే సరిగ్గా సరిపోకపోతే ఏం చేయాలి అని అడగండి. రోజువారీ వాడకం, భోజనం, అటాచ్మెంట్లు, రిటైనర్ల గురించి ఈ ఏడు విషయాలు తెలుసుకోండి.</p> <p><a href="/invisalign-aligners-treatment-in-rajahmundry.php">క్లియర్ అలైనర్ల కోసం చేసే పరీక్షలు</a></p>',
                ],
            ],
        ],
        92 => [
            'en' => [
                'intro' => [
                    'Planning to start a family is an exciting milestone. From',
                    '<p>A check-up before pregnancy gives you time to address tooth pain, decay or bleeding gums. If you are already pregnant, tell your dentist. Necessary dental care can still be provided during pregnancy, and pain or swelling should be assessed promptly.</p> <p><a href="/gum-care-treatment-in-rajahmundry.php">When bleeding gums need attention</a></p>',
                ],
            ],
            'te' => [
                'intro' => [
                    'కుటుంబాన్ని ప్రారంభించాలనే నిర్ణయం జీవితంలో ఒక',
                    '<p>గర్భధారణకు ముందు దంత పరీక్ష చేయించుకుంటే పంటి నొప్పి, పుచ్చు లేదా చిగుళ్ల నుంచి రక్తం రావడం వంటి సమస్యలకు చికిత్స తీసుకోవచ్చు. ఇప్పటికే గర్భవతి అయితే వైద్యుడికి చెప్పండి. గర్భధారణ సమయంలోనూ అవసరమైన దంత చికిత్స తీసుకోవచ్చు. నొప్పి లేదా వాపు ఉంటే ఆలస్యం చేయవద్దు.</p> <p><a href="/gum-care-treatment-in-rajahmundry.php">చిగుళ్ల నుంచి రక్తం వస్తే ఎప్పుడు వైద్యుడిని కలవాలి</a></p>',
                ],
            ],
        ],
    ];

    return $articles[$id][$language] ?? [];
}
