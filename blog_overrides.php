<?php
require_once __DIR__ . '/blog_article_copy.php';

/**
 * Per-article SEO and content corrections for blog posts (SEO change list, Dec 2026).
 *
 * The articles themselves live in the `blogs` table. These values are applied
 * when a page is rendered, so they take effect without editing the database:
 *
 *   seo_title   - <title> of the article page (independent of the H1)
 *   description - meta description (replaces the auto-generated excerpt)
 *   h1          - English heading shown in #title-en, on blog cards and in related posts
 *   en / te     - small edits to the English / Telugu article HTML
 *
 * Content edits only run when their target text is found. If an article is
 * later re-edited in the admin panel, an edit that no longer matches is skipped.
 *
 * Edit types:
 *   ['append', needle, html]     add html at the end of the paragraph/list item containing needle
 *   ['replace', old, new]        replace every occurrence of old with new
 *   ['link', hrefPart, textOrNull, newHref]
 *                                change the href of <a> tags whose href contains hrefPart
 *                                (and whose text equals textOrNull, when given); the text is kept
 */

function blog_overrides(): array
{
    return [
        92 => [
            'seo_title' => 'Dental Checkup Before Pregnancy | What to Ask',
            'description' => 'Planning a pregnancy? Read about gum sensitivity, cavities and the dental concerns you may want to discuss at a checkup before conception.',
            'h1' => 'Why Schedule a Dental Checkup Before Pregnancy?',
            'en' => [
                ['append', 'A pre-pregnancy dental visit gives your dentist an opportunity',
                    ' If you are planning a pregnancy, you can <a href="appointment.php">request a dental checkup</a> at Krishna Denta Cure.'],
            ],
        ],
        91 => [
            'seo_title' => 'Starting Invisalign? 7 Things to Know Before You Begin',
            'description' => 'What changes when you start Invisalign? Explore seven things to consider, including daily wear, cleaning your trays, attachments and early discomfort.',
            'h1' => '7 Things to Know Before Starting Invisalign',
        ],
        90 => [
            'seo_title' => 'Teeth Cleaning vs Whitening | What’s the Difference?',
            'description' => 'Why might teeth look much the same after a cleaning? Compare scaling and polishing with whitening and see which kinds of stains each can address.',
            'h1' => 'Teeth Cleaning vs Whitening: What Changes Your Tooth Colour?',
        ],
        89 => [
            'seo_title' => 'Can a Root Canal and Crown Be Done in One Day?',
            'description' => 'Follow a toothache case from diagnosis to a root canal and crown. Find out what can affect whether both procedures fit into a single visit.',
            'h1' => 'When Can a Root Canal and Crown Be Done in One Visit?',
        ],
        88 => [
            'seo_title' => 'Same-Day Zirconia Crowns | How the Process Works',
            'description' => 'Can a zirconia crown be ready in about two hours? Follow the steps from a digital scan to design and fitting, and see why timing varies by case.',
            'h1' => 'How Same-Day Zirconia Crowns Are Made and Fitted',
            'en' => [
                ['append', 'the Zirconia crown is securely placed over the prepared tooth',
                    ' Read more about <a href="dental-crown-bridge-treatment-in-rajahmundry.php">dental crowns and bridges</a> at Krishna Denta Cure.'],
            ],
        ],
        87 => [
            'seo_title' => 'Types of Tooth Stains and What Can Cause Them',
            'description' => 'Tea, coffee and tobacco can leave different marks on teeth. Learn what stain colour may suggest and why a dentist checks the cause before treatment.',
            'h1' => 'What Causes Brown and Yellow Stains on Teeth?',
            'en' => [
                ['append', 'If stains remain despite regular brushing',
                    ' Find out what happens during <a href="teeth-cleaning-treatment-in-rajahmundry.php">cleaning and polishing</a>.'],
            ],
        ],
        82 => [
            'seo_title' => 'Chewing Gum Every Day | Effects on Teeth and Jaw',
            'description' => 'Does chewing gum all day affect your jaw? Read about jaw strain, the difference between sugary and sugar-free gum, and habits worth reviewing.',
            'h1' => 'How Frequent Gum Chewing Can Affect Your Teeth and Jaw',
            'en' => [
                ['append', 'If these symptoms continue for several days',
                    ' You can <a href="appointment.php">request a dental assessment</a> at Krishna Denta Cure.'],
                ['replace', 'Early diagnosis allows dental problems to be treated before they become more serious or costly.',
                    'An early dental check-up can help identify a problem before it becomes more serious.'],
            ],
            'te' => [
                ['replace', 'సమస్య చిన్నగా ఉన్నప్పుడే గుర్తిస్తే, తక్కువ ఖర్చుతో మరియు సులువుగా చికిత్స చేయవచ్చు.',
                    'సమస్య తీవ్రమయ్యే ముందే గుర్తించడానికి దంత పరీక్ష సహాయపడుతుంది.'],
            ],
        ],
        83 => [
            'seo_title' => 'Electric vs Manual Toothbrush | Which Should You Use?',
            'description' => 'Compare electric and manual toothbrushes, the spots people often miss near the gumline and back teeth, and how brushing technique affects cleaning.',
            'h1' => 'Electric vs Manual Toothbrush: Where Technique Matters',
            'en' => [
                ['append', 'No toothbrush can fully remove hardened tartar',
                    ' Learn what happens during <a href="teeth-cleaning-treatment-in-rajahmundry.php">professional teeth cleaning</a>.'],
                ['replace', 'The truth is simple: the best toothbrush isn\'t necessarily the most expensive one. The best toothbrush is the one that helps you clean your teeth effectively every single day.',
                    'Choose a toothbrush that helps you clean your teeth thoroughly every day.'],
            ],
            'te' => [
                ['replace', 'అత్యంత ఖరీదైన బ్రష్ బెస్టో కాదో చెప్పలేం కానీ, ప్రతిరోజూ పళ్ళను సరిగ్గా క్లీన్ చేసే బ్రషే నిజమైన బెస్ట్ బ్రష్!',
                    'రోజూ పళ్లను శుభ్రంగా తోముకోవడానికి మీకు సౌకర్యంగా ఉండే బ్రష్ ఎంచుకోండి.'],
            ],
        ],
        84 => [
            'seo_title' => 'Dental Anxiety | How Scans and Lasers May Help',
            'description' => 'Nervous about a dental visit? See what digital X-rays, intraoral scanners and dental lasers do, and how they can change the experience in the chair.',
            'h1' => 'How Dental Technology Can Help Nervous Patients',
            'en' => [
                ['append', 'we combine advanced digital dentistry, laser technology',
                    ' You can also <a href="contact.php">ask the clinic about your visit</a> before you come in.'],
            ],
        ],
        85 => [
            'seo_title' => '3 Signs Your Child May Need an Orthodontic Checkup',
            'description' => 'Read why persistent thumb sucking, mouth breathing or difficulty closing the lips may be worth discussing with your child’s dentist or orthodontist.',
            'h1' => 'When to See an Orthodontist: 3 Signs to Watch in Children',
            'en' => [
                ['append', 'Early assessment provides valuable insight',
                    ' Read about <a href="orthodontic-treatment-in-rajahmundry.php">orthodontic assessment and braces</a> at Krishna Denta Cure.'],
            ],
        ],
        86 => [
            'seo_title' => 'Conscious Sedation for Dental Anxiety | What to Expect',
            'description' => 'Find out what conscious sedation means in dentistry, why some patients consider it and what to discuss with a dentist before a procedure.',
            'h1' => 'How Conscious Sedation Works for Dental Anxiety',
            'en' => [
                ['append', 'compassionate care to provide anxiety-free',
                    ' You can <a href="contact.php">ask about options for dental anxiety</a> before booking a visit.'],
            ],
        ],
        78 => [
            'seo_title' => 'Eating with Clear Aligners | A Guide to Mealtimes',
            'description' => 'Can you eat your usual meals with clear aligners? Learn when trays come out, how to look after them at mealtimes and what happens after eating.',
            'h1' => 'Can You Eat Normally with Clear Aligners?',
            'en' => [
                ['append', 'because aligners are </span>',
                    ' Learn more about <a href="invisalign-aligners-treatment-in-rajahmundry.php">clear aligner treatment</a>.'],
            ],
        ],
        75 => [
            'seo_title' => 'How Dental Veneers Can Change a Smile',
            'description' => 'What goes into a celebrity smile? Find out how veneers can change tooth shape and colour, and what a dentist considers before recommending them.',
            'h1' => 'Celebrity Smiles: What Can Dental Veneers Change?',
            'en' => [
                // The old link wrapped the first words of a sentence ("Dental veneers are very thin...").
                // Keep those words as plain text and add the new link text at the end of the same paragraph.
                ['unlink', 'dentalveneers_treatment_in_rajahmundry'],
                ['append', 'custom-made covers placed on the front surface of your teeth',
                    ' Book a <a href="dental-veneers-treatment-in-rajahmundry.php">dental veneer consultation</a> to find out whether veneers suit your teeth.'],
                ['replace', 'Composite veneers are made directly on your teeth using tooth-colored material. They can often be completed in one visit. They are more affordable but may not last as long as porcelain.',
                    'Composite veneers are shaped on your teeth with a tooth-coloured material. Your dentist can explain how they differ from porcelain veneers.'],
            ],
            'te' => [
                ['replace', 'ఇవి డాక్టర్ గారు నేరుగా క్లినిక్‌లోనే తయారు చేస్తారు. ఒకే విజిట్‌లో పని పూర్తవుతుంది, ఖర్చు కూడా తక్కువ. కానీ ఇవి పోర్సిలీన్ అంత కాలం మన్నికగా ఉండకపోవచ్చు.',
                    'వీటిని దంతవైద్యుడు పంటి రంగుకు సరిపోయే పదార్థంతో నేరుగా పంటిపైనే తయారు చేస్తారు.'],
            ],
        ],
        73 => [
            'seo_title' => 'What Happens If You Don’t Replace a Missing Tooth?',
            'description' => 'A gap can affect more than your smile. Explore possible changes in the jawbone, bite and nearby teeth, plus options for replacing a missing tooth.',
            'h1' => 'How a Missing Tooth Can Affect Your Bite and Jawbone',
            'en' => [
                ['append', ' sit on the gums and replace the visible tooth.',
                    ' Read more about <a href="dental-dentures-treatment-in-rajahmundry.php">dentures for missing teeth</a>.'],
            ],
            'te' => [
                ['replace', 'సరైన సమయంలో చికిత్స తీసుకోవడం వల్ల భవిష్యత్తులో వచ్చే ఖరీదైన మరియు క్లిష్టమైన సమస్యల నుండి తప్పించుకోవచ్చు.',
                    'చికిత్సకు ఏ సమయం అనుకూలమో దంతవైద్యుడిని అడిగి తెలుసుకోండి.'],
            ],
        ],
        72 => [
            'seo_title' => 'Clear Aligners for Adults | An Alternative to Braces',
            'description' => 'Thinking about straightening crowded or shifting teeth as an adult? Read how removable aligners work and what to consider when comparing them with braces.',
            'h1' => 'Clear Aligners for Adults Who Are Considering Braces',
            'en' => [
                ['replace', ' with more than 27 years of experience in tooth alignment and bite correction.',
                    '. Dr. B. Suresh Kumar has 27+ years of experience in dentistry.'],
                // "choose clear aligners in Rajahmundry instead of traditional braces" -> keep the sentence readable
                ['unlink', 'invisalignaligners_clearaligners_treatment_in_rajahmundry'],
                ['replace', 'clear aligners in Rajahmundry</strong>', 'clear aligners</strong>'],
                ['append', 'instead of traditional braces.',
                    ' Book a <a href="invisalign-aligners-treatment-in-rajahmundry.php">clear aligner assessment</a> to see whether aligners suit you.'],
            ],
            'te' => [
                // "has more than 27 years of experience in straightening teeth" -> "in dentistry"
                ['replace', 'ఆయనకు పళ్లను సరిచేయడంలో', 'ఆయనకు దంత వైద్యంలో'],
            ],
        ],
        71 => [
            'seo_title' => 'Why Are My Teeth Yellow Even After Brushing?',
            'description' => 'Brushing twice a day but still noticing yellow teeth? Learn why some stains remain after brushing and when a dentist might discuss whitening.',
            'h1' => 'Why Teeth Can Look Yellow Even After Brushing Twice a Day',
            'en' => [
                ['link', 'teethwhitening_treatment_in_rajahmundry', null, 'teeth-whitening-treatment-in-rajahmundry.php'],
                ['replace', '>professional teeth whitening treatment in Rajahmundry</a>', '>professional teeth whitening</a>'],
                ['replace',
                    '<h3><strong style="background-color: transparent; color: rgb(0, 0, 0);">What is the cost of teeth whitening in Rajahmundry?</strong></h3>'
                    . '<p><span style="background-color: transparent; color: rgb(0, 0, 0);">The cost varies depending on the treatment method. A consultation at Krishna Denta Cure provides exact pricing.</span></p>', ''],
            ],
            'te' => [
                // Renumber the following question only when the preceding pair is removed.
                ['replace',
                    '<p><strong style="background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);">4. రాజమండ్రిలో టీత్ వైటనింగ్ ఖర్చు ఎంత ఉంటుంది?</strong></p>'
                    . '<p><span style="background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);">ట్రీట్‌మెంట్ కోసం వాడే పద్ధతిని బట్టి ఖర్చు మారుతూ ఉంటుంది. దీని గురించి కచ్చితమైన వివరాల కోసం రాజమండ్రిలోని \'కృష్ణా డెంటా క్యూర్\' క్లినిక్‌లో సంప్రదించవచ్చు.</span></p>'
                    . '<p><strong style="background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);">5. రాజమండ్రిలో బెస్ట్ టీత్ వైటనింగ్ ఎక్కడ దొరుకుతుంది?</strong></p>',
                    '<p><strong style="background-color: rgb(255, 255, 255); color: rgb(0, 0, 0);">4. రాజమండ్రిలో బెస్ట్ టీత్ వైటనింగ్ ఎక్కడ దొరుకుతుంది?</strong></p>'],
            ],
        ],
        68 => [
            'seo_title' => 'Tooth Loss After an Accident | What Happens to the Jaw?',
            'description' => 'Explore the longer-term effects of losing a tooth in an accident, including changes in chewing pressure, jawbone support and replacement options.',
            'h1' => 'How Losing a Tooth in an Accident Can Affect the Jawbone',
            'en' => [
                ['append', 'Dental implants replace both the missing tooth and its root',
                    ' Read about <a href="dental-implants-treatment-in-rajahmundry.php">dental implant options</a> at Krishna Denta Cure.'],
                ['replace', 'Doing nothing makes things worse. Once bone is lost, it does not grow back on its own. Waiting only makes treatment harder, longer, and more expensive later.',
                    'After losing a tooth, ask a dentist to check the area and explain how the gap may affect your bite and jawbone.'],
            ],
            'te' => [
                ['replace', 'ఎముక ఒకసారి కరిగిపోతే మళ్ళీ దానంతట అది రాదు. ఆలస్యం చేసేకొద్దీ ట్రీట్మెంట్ కష్టమవుతుంది మరియు ఖర్చు కూడా పెరుగుతుంది.',
                    'పన్ను ఊడిపోతే దంతవైద్యుడిని సంప్రదించండి. ఆ ఖాళీ వల్ల పళ్లు కలిసే తీరు, దవడ ఎముక ఎలా ప్రభావితం కావచ్చో తెలుసుకోండి.'],
            ],
        ],
        63 => [
            'seo_title' => 'Wedding Smile Planning | When to See a Dentist',
            'description' => 'Planning dental care before your wedding? Read Dr. B. Suresh Kumar’s tips on allowing time to discuss stains, gaps and treatment options before the day.',
            'h1' => 'When Should You Plan Dental Care Before Your Wedding?',
            'en' => [
                ['append', 'advises you to plan your smile makeover early too',
                    ' Read more about <a href="smile-makeover-treatment-in-rajahmundry.php">planning a smile makeover</a>.'],
                ['link', 'krishnadentacureclinic.com/doctors"', null, 'doctors.php'],
                ['link', 'teethcleaning_treatment_in_rajahmundry', null, 'teeth-cleaning-treatment-in-rajahmundry.php'],
                ['link', 'krishnadentacureclinic.com/"', 'dental cleaning in Rajahmundry', 'teeth-cleaning-treatment-in-rajahmundry.php'],
            ],
        ],
        61 => [
            'seo_title' => 'Krishna Denta Cure’s Story and the Tooth Universe Vision',
            'description' => 'Discover how Dr. B. Suresh Kumar started Krishna Denta Cure in Rajahmundry, how the team marked a milestone and what inspired the Tooth Universe vision.',
            'h1' => 'The Story of Krishna Denta Cure and Tooth Universe',
            'en' => [
                ['append', ' was founded',
                    ' Read more <a href="about.php">about Krishna Denta Cure</a>.'],
                ['link', 'krishnadentacureclinic.com/doctors"', null, 'doctors.php'],
            ],
            'te' => [
                ['replace', 'గ్లోబల్ స్టాండర్డ్స్:',
                    'స్థానికంగా దంత సంరక్షణ:'],
                ['replace', 'విదేశీ స్థాయి నాణ్యతను లోకల్ ధరలకే అందించడం దీని ప్రత్యేకత.',
                    'రాజమండ్రిలోనే రోగులకు దంత చికిత్స అందించడం మా లక్ష్యం.'],
            ],
        ],
        58 => [
            'seo_title' => 'How Dental Implants Work to Replace Missing Teeth',
            'description' => 'What does a dental implant support? Learn how the post, healing stage and replacement tooth fit together, and when implants may be considered.',
            'h1' => 'How Dental Implants Replace Missing Teeth',
            'en' => [
                ['link', 'blogs.php?service=', 'advanced dental implant treatment', 'dental-implants-treatment-in-rajahmundry.php'],
                ['replace', '>advanced dental implant treatment</a>', '>implant treatment in Rajahmundry</a>'],
                ['replace', 'With proper care, implants can last for decades, making them a cost-effective choice.',
                    'With regular care and check-ups, dental implants can last for many years.'],
                ['replace', 'We create a customized treatment plan, explaining timelines, procedures, and costs clearly.',
                    'We explain the steps of your treatment and how long each stage may take.'],
            ],
            'te' => [
                ['replace', 'మీ బడ్జెట్ మరియు అవసరానికి తగ్గట్టుగా ఒక ప్లాన్ తయారు చేస్తాం.',
                    'మీ దంతాల పరిస్థితిని బట్టి చికిత్స దశలు, వాటికి పట్టే సమయం గురించి వివరిస్తాం.'],
            ],
        ],
        56 => [
            'seo_title' => 'Bad Breath When Talking | Causes and Ways to Manage It',
            'description' => 'Worried about bad breath when speaking? Explore tongue coating, dry mouth and other common causes, plus care options for persistent odour.',
            'h1' => 'Worried About Bad Breath When You Speak?',
            'en' => [
                ['append', 'Persistent bad breath, especially with bleeding gums',
                    ' Read about our <a href="bad-breath-treatment-in-rajahmundry.php">assessment for persistent bad breath</a>.'],
            ],
        ],
        54 => [
            'seo_title' => 'Why Do My Gums Bleed When I Brush?',
            'description' => 'Explore why gums can bleed during brushing, what a gum assessment involves and how a dentist chooses between cleaning and further gum treatment.',
            'h1' => 'Bleeding Gums When Brushing: Causes and Treatment Options',
            'en' => [
                ['link', 'gum.php', 'Gum treatment', 'gum-care-treatment-in-rajahmundry.php'],
                ['replace', '>Gum treatment</a>', '>Gum disease treatment</a>'],
                ['replace', 'Personalised Plan: We explain your diagnosis and recommend a treatment plan with clear options, timelines, and costs.',
                    'Personalised Plan: We explain the diagnosis, discuss your treatment options and outline the next steps.'],
            ],
        ],
    ];
}

/** Override values for one article id (empty array when there are none). */
function blog_override(int $id): array
{
    return blog_overrides()[$id] ?? [];
}

/** English heading to display for an article: the override H1, else the stored title. */
function blog_display_title(int $id, string $storedTitle): string
{
    return blog_override($id)['h1'] ?? $storedTitle;
}

function blog_normalize_text(string $text): string
{
    return trim(preg_replace('/\s+/u', ' ', $text));
}

function blog_plain_text(string $html): string
{
    return blog_normalize_text(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

/** Keep subsequent edits made in the article editor when the opening no longer matches. */
function blog_intro(int $id, string $language, string $html): string
{
    $intro = blog_article_copy($id, $language)['intro'] ?? null;
    return $intro && strpos(blog_plain_text($html), $intro[0]) === 0 ? $intro[1] : $html;
}

function blog_preview(int $id, string $html, int $limit): string
{
    $text = blog_plain_text(blog_intro($id, 'en', $html));
    $excerpt = function_exists('mb_substr') ? mb_substr($text, 0, $limit, 'UTF-8') : substr($text, 0, $limit);
    return htmlspecialchars($excerpt, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Apply content edits to a set of HTML parts (e.g. main + full content).
 * Each edit is applied to the parts it matches; 'append' only to the first match.
 * Returns the edited parts and the number of edits that found their target.
 */
function blog_apply_edits(array $parts, array $edits): array
{
    $applied = 0;

    foreach ($edits as $edit) {
        $type = $edit[0];
        $hit = false;

        foreach ($parts as $k => $html) {
            $html = (string) $html;

            if ($type === 'append') {
                [, $needle, $add] = $edit;
                if (strpos($html, $add) !== false) {
                    break;
                }
                $pos = strpos($html, $needle);
                if ($pos === false) {
                    continue;
                }
                $ends = array_filter([strpos($html, '</p>', $pos), strpos($html, '</li>', $pos)], fn($v) => $v !== false);
                if (!$ends) {
                    continue;
                }
                $at = min($ends);
                $parts[$k] = substr($html, 0, $at) . $add . substr($html, $at);
                $hit = true;
                break; // one link per article
            }

            if ($type === 'replace') {
                [, $old, $new] = $edit;
                if (strpos($html, $old) !== false) {
                    $parts[$k] = str_replace($old, $new, $html);
                    $hit = true;
                }
                continue;
            }

            if ($type === 'link' || $type === 'unlink') {
                $hrefPart = $edit[1];
                $text = $edit[2] ?? null;
                $newHref = $edit[3] ?? null;
                $count = 0;
                $parts[$k] = preg_replace_callback(
                    '~<a\b([^>]*)\bhref="([^"]*)"([^>]*)>(.*?)</a>~s',
                    function ($m) use ($type, $hrefPart, $text, $newHref, &$count) {
                        if (strpos('href="' . $m[2] . '"', $hrefPart) === false) {
                            return $m[0];
                        }
                        if ($type === 'link' && $text !== null && trim(strip_tags($m[4])) !== $text) {
                            return $m[0];
                        }
                        $count++;
                        if ($type === 'unlink') {
                            return $m[4];
                        }
                        // Internal link: same tab, no noopener needed.
                        $attrs = preg_replace('~\s*\b(target|rel)="[^"]*"~', '', $m[1] . $m[3]);
                        return '<a' . $attrs . ' href="' . htmlspecialchars($newHref, ENT_QUOTES) . '">' . $m[4] . '</a>';
                    },
                    $html
                );
                if ($count > 0) {
                    $hit = true;
                }
            }
        }

        if ($hit) {
            $applied++;
        }
    }

    return [$parts, $applied];
}

/**
 * Meta description from article text when no saved description exists:
 * whole sentences up to about 160 characters, never cut mid-sentence.
 */
function blog_summary_description(string $text, string $fallback): string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    if ($text === '') {
        return $fallback;
    }

    $sentences = preg_split('/(?<=[.!?])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    $out = '';
    foreach ($sentences as $sentence) {
        $candidate = $out === '' ? $sentence : $out . ' ' . $sentence;
        if ($out !== '' && mb_strlen($candidate) > 160) {
            break;
        }
        $out = $candidate;
        if (mb_strlen($out) >= 110) {
            break;
        }
    }

    return $out;
}
