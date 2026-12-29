-- =============================================================================
-- AATech Digital Safety and Literacy Platform
-- Seed data: settings + bilingual educational resources (English / Hausa).
-- Safe to re-run (uses INSERT ... ON DUPLICATE KEY UPDATE).
-- =============================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------------
-- Runtime settings (non-secret)
-- ---------------------------------------------------------------------------
INSERT INTO settings (setting_key, setting_value) VALUES
    ('public_analyzer_enabled', '1'),
    ('default_language', 'en'),
    ('privacy_store_raw_default', '0'),
    ('privacy_notice_version', '2026-01')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- ---------------------------------------------------------------------------
-- Educational resources
-- ---------------------------------------------------------------------------
INSERT INTO resources
    (slug, category, icon, title_en, title_ha, summary_en, summary_ha, body_en, body_ha, reading_minutes, sort_order, is_published)
VALUES
(
    'spotting-fake-news',
    'misinformation',
    'search',
    'Spotting Fake News',
    'Gane Labaran Ƙarya',
    'Simple checks you can run before you believe or share a story you see online.',
    'Hanyoyi masu sauƙi da za ka bi kafin ka gaskata ko yada labarin da ka gani a yanar gizo.',
    'Fake news is false or misleading information that is presented as if it were real news. It spreads fast on WhatsApp, Facebook, TikTok and X because it is designed to make you feel a strong emotion - fear, anger, or excitement.

Before you believe or share a story, ask these four questions:

1. WHO is the source? Is it a recognised news organisation, or an anonymous account? Check whether other independent and trusted outlets are reporting the same thing.
2. WHEN was it published? Old stories are sometimes reshared to look like breaking news. Check the date.
3. WHAT is the evidence? Are there named people, dates and places, or only screenshots and forwarded messages? Screenshots are easy to fake.
4. WHY are you being shown this? If the message asks you to "forward to 10 people" or threatens you if you do not share, that is a warning sign.

Practical tip for Nigeria: verify with trusted outlets such as the major national newspapers, the fact-checking desks of the international news wires, or official government and agency handles before you pass anything on.',
    'Labaran ƙarya bayani ne na ƙarya ko na yaudara da ake gabatarwa kamar dai labari na gaskiya ne. Yana yaɗuwa da sauri a WhatsApp, Facebook, TikTok da X domin an tsara shi ne don ya sa ka ji wani ƙarfin motsin rai - tsoro, fushi, ko sha''awa.

Kafin ka gaskata ko ka yada labari, ka tambayi waɗannan tambayoyi huɗu:

1. WANENE tushen labarin? Ƙungiyar labarai da aka sani ce, ko asusun da ba a san shi ba? Ka duba ko wasu kafofin labarai masu zaman kansu da aminci suna ba da irin wannan labari.
2. YAWANCE aka wallafa shi? Wani lokaci ana sake yada tsofaffin labarai don su yi kama da sabbin labarai. Ka duba kwanan wata.
3. MENE ne hujjar? Akwai sunayen mutane, kwanaki da wurare, ko hotunan allo da saƙon da aka tura kawai? Yana da sauƙi a ƙirƙira hotunan allo.
4. ME YA SA ake nuna maka wannan? Idan saƙon ya ce ka "tura wa mutane 10" ko ya yi maka barazana idan ba ka yada ba, wannan alama ce ta haɗari.

Shawara ta musamman ga Najeriya: ka tabbatar da labari ta manyan jaridun ƙasa, sassan tabbatar da gaskiya na kamfanonin labarai na ƙasa da ƙasa, ko shafukan hukuma na gwamnati kafin ka miƙa shi.',
    4, 10, 1
),
(
    'scam-messages',
    'scams',
    'shield',
    'Recognising Scam and Phishing Messages',
    'Gane Saƙonnin Zamba da Yaudara',
    'How to recognise messages that are trying to steal your money, passwords or identity.',
    'Yadda za ka gane saƙonnin da suke ƙoƙarin sata kuɗinka, kalmomin sirri ko sunanka.',
    'Scams and phishing messages try to trick you into sending money or handing over personal details. They usually want you to act fast, without thinking.

Common warning signs:

- URGENCY: "Your account will be blocked in 24 hours", "Act now or lose your prize".
- FREE MONEY: lotteries you never entered, "government grants", "you have been selected".
- SECRETS: requests for your PIN, CVV, one-time password (OTP), password or BVN.
- WEIRD LINKS: links that look almost right but are not (for example "gtbank-secure-login.com" instead of "gtbank.com").
- PAYMENT FIRST: "Pay a small fee to receive a big loan or job."
- PRESSURE TO KEEP QUIET: "Do not tell anyone about this."

Remember: a real bank, government agency or company will NEVER ask you for your PIN, OTP, CVV or full password through a message, call or email.

What to do: stop, do not click, do not send money, verify through an official phone number or app you opened yourself, and report the message to the platform and to the relevant authority.',
    'Saƙonnin zamba da yaudara suna ƙoƙarin yaudarar ka don ka aika kuɗi ko ka ba da bayanan sirri. Yawanci suna so ka yi aiki da sauri, ba tare da ka yi tunani ba.

Alamomin haɗari da suka zama ruwan dare:

- GAGGAWA: "Za a rufe asusunka cikin sa''o''i 24", "Yi aiki yanzu ko ka rasa kyautar".
- KUƊI NA KYAU: irin caca da ba ka shiga ba, "tallafin gwamnati", "an zaɓe ka".
- SIRRUKA: neman PIN ɗinka, CVV, kalmar sirri ta lokaci ɗaya (OTP), kalmar sirri ko BVN.
- HANYOYIN YANAR GIZO MASU BAN AL''ADA: hanyoyin da suka yi kusa da daidai amma ba daidai ba (misali "gtbank-secure-login.com" maimakon "gtbank.com").
- BIYA DA FARKO: "Ka biya kuɗi kaɗan don samun babban rance ko aiki."
- MATSIN RIKON ASIRI: "Kar ka faɗa wa kowa wannan."

Ka tuna: ingantaccen banki, hukumar gwamnati ko kamfani BA ZA su taɓa neman PIN ɗinka, OTP, CVV ko cikakken kalmar sirri ta saƙo, kira ko imel ba.

Abin da za ka yi: tsaya, kar ka danna, kar ka aika kuɗi, ka tabbatar ta lambar waya ta hukuma ko manhajar da ka buɗe da kanka, sannan ka kai ƙarar saƙon ga dandali da hukumar da ta dace.',
    5, 20, 1
),
(
    'passwords-and-accounts',
    'accounts',
    'lock',
    'Strong Passwords and Account Safety',
    'Kalmar Sirri Mai Ƙarfi da Kare Asusu',
    'Protect your accounts with strong passwords, two-step verification and safe device habits.',
    'Kare asusunka da kalmar sirri mai ƙarfi, tabbatarwa mataki biyu da halaye masu aminci na na''ura.',
    'Your accounts are the doors to your digital life. A weak password is like leaving the door unlocked.

Make passwords strong:
- Use at least 12 characters, mixing upper and lower case letters, numbers and symbols.
- Do not use your name, birthday, "password", "123456" or your phone number.
- Use a DIFFERENT password for every important account (email, banking, social media).

Turn on two-step verification (2FA):
Even if someone learns your password, 2FA asks for a second proof, usually a code sent to your phone or an authenticator app. This single step blocks most account takeovers.

Other habits:
- Never share your password or one-time codes with anyone, including friends.
- Log out of shared computers and public phones.
- Keep your phone and apps updated and lock your screen with a PIN or fingerprint.
- Be careful with public Wi-Fi; avoid banking on open networks.',
    'Asusunka su ne ƙofofin rayuwarka ta yanar gizo. Kalmar sirri mai rauni kamar barin ƙofar a buɗe take.

Ka sa kalmar sirri ta yi ƙarfi:
- Yi amfani da haruffa 12 aƙalla, tare da manyan da ƙananan haruffa, lambobi da alamomi.
- Kar ka yi amfani da sunanka, ranar haihuwa, "password", "123456" ko lambar wayarka.
- Yi amfani da kalmar sirri DABAM da kowane muhimmin asusu (imel, banki, kafofin sada zumunta).

Ka kunna tabbatarwa mataki biyu (2FA):
Ko da wani ya san kalmar sirrinka, 2FA yana neman wata hujja ta biyu, yawanci lambar da aka aika wa wayarka ko manhajan tabbatarwa. Wannan mataki ɗaya yana hana yawancin sace asusu.

Wasu halaye:
- Kar ka taɓa raba kalmar sirrinka ko lambobin lokaci ɗaya da kowa, har da abokai.
- Ka fita daga na''urorin da ake rabawa da wayoyin jama''a.
- Ka sabunta wayarka da manhajoji kuma ka kulle allonka da PIN ko yatsan sawu.
- Ka yi hankali da Wi-Fi na jama''a; ka guji yin banki a hanyoyin sadarwa buɗaɓɓu.',
    3, 30, 1
),
(
    'protecting-personal-information',
    'privacy',
    'user-shield',
    'Protecting Your Personal Information',
    'Kare Bayananka na Sirri',
    'What counts as personal information, why it matters, and how to keep it safe online.',
    'Abin da ake nufi da bayanan sirri, me ya sa suke da muhimmanci, da yadda za ka kiyaye su.',
    'Personal information is any detail that can identify you or your family. It includes your full name, home address, school, phone number, photographs, voice, location, BVN, NIN and account numbers.

Why it matters:
Scammers, kidnappers and identity thieves can use this information against you. Once your information is online it is very hard to remove.

How to protect it:
- Think before you post. Do not share your address, school name, class, daily routine or live location.
- Check your privacy settings on every app, and set profiles for friends only.
- Be careful with photos: they can show your school uniform, house or street signs.
- Do not take part in online "challenges" that ask for personal details or photos.
- Be suspicious of strangers who are very friendly and quickly ask for personal details or money.

If something looks wrong, tell a trusted adult - a parent, guardian, teacher or a trusted older family member - immediately.',
    'Bayanan sirri duk wani bayani ne da zai iya gane kai ko iyalinka. Ya haɗa da cikakken sunanka, adireshin gida, makaranta, lambar waya, hotuna, murya, wurin da kake, BVN, NIN da lambobin asusu.

Me ya sa suke da muhimmanci:
Masu zamba, masu garkuwa da mutane da masu sata suna iya amfani da waɗannan bayanai a kanka. Da zarar bayananka ya shiga yanar gizo yana da wuya a cire shi.

Yadda za ka kiyaye su:
- Ka yi tunani kafin ka wallafa. Kar ka raba adireshinka, sunan makaranta, aji, ayyukan yau da kullum ko wurin da kake a halin yanzu.
- Ka duba saitunan sirri a kowace manhaja, kuma ka sa bayanan martaba don abokai kawai.
- Ka yi hankali da hotuna: suna iya nuna rigar makarantarka, gidanka ko alamar titi.
- Kar ka shiga cikin "ƙalubalen" yanar gizo da suke neman bayanan sirri ko hotuna.
- Ka yi shakka da baƙi da suka yi abokantaka sosai sannan suka nemi bayanan sirri ko kuɗi da sauri.

Idan wani abu ya yi kama da ba daidai ba, ka gaya wa babban mutum da ka amince da shi - iyaye, waliyyi, malami ko dattijon iyali - nan take.',
    4, 40, 1
),
(
    'cyberbullying',
    'wellbeing',
    'heart',
    'Cyberbullying: Staying Safe and Kind Online',
    'Cin Zarafi ta Yanar Gizo: Kasancewa Lafiya da Kirki',
    'What to do if you or a friend is being bullied or harassed online.',
    'Abin da za ka yi idan ana cin zarafin kai ko abokinka a yanar gizo.',
    'Cyberbullying is when someone uses phones, apps or the internet to hurt, embarrass, threaten or exclude another person. It can happen to anyone and it is never your fault.

Warning signs to watch for in yourself or a friend:
- Being upset or withdrawn after using a phone or laptop.
- Hiding the screen or avoiding certain apps.
- Receiving threatening, insulting or repeated unwanted messages.

What to do:
1. Do not reply or retaliate. Arguing often makes it worse.
2. Save the evidence. Take screenshots of the messages before blocking.
3. Block and report the person using the app''s built-in tools.
4. Tell a trusted adult. You are not "snitching"; you are protecting yourself and others.
5. If there are threats of violence or sexual content, this is serious - report it to the platform, to your school and, where necessary, to the police.

Be kind online: what you type can deeply affect someone. Treat people the way you would want to be treated.',
    'Cin zarafi ta yanar gizo shi ne lokacin da wani ya yi amfani da waya, manhajoji ko intanet don ya cutar, ya ba da kunya, ya yi barazana ko ya ware wani. Yana iya faruwa ga kowa kuma ba laifinka ba ne.

Alamomin da za ka lura da su a kanka ko wurin abokinka:
- Baƙin ciki ko janyewa bayan yin amfani da waya ko kwamfuta.
- Ɓoyen allo ko guje wa wasu manhajoji.
- Karɓar saƙonni na barazana, zagi ko waɗanda ba a so akai-akai.

Abin da za ka yi:
1. Kar ka amsa ko ka rama. Yin husuma yakan ƙara muni.
2. Ka adana shaida. Ka ɗauki hotunan allo na saƙonnin kafin ka toshe.
3. Ka toshe sannan ka kai ƙara kan mutumin ta kayan aikin manhajar.
4. Ka gaya wa babban mutum da ka amince da shi. Ba "ɗan leƙen asiri" ba ne; kana kare kanka da wasu.
5. Idan akwai barazanar tashin hankali ko abubuwan batsa, wannan lamari ne mai tsanani - ka kai ƙara ga dandali, makarantarka kuma idan ya zama dole, ga ''yan sanda.

Ka kasance mai kirki a yanar gizo: abin da ka rubuta yana iya shafar wani sosai. Ka bi mutane yadda kake so a bi ka.',
    4, 50, 1
),
(
    'verify-before-sharing',
    'misinformation',
    'check',
    'How to Verify Information Before Sharing',
    'Yadda Za a Tabbatar da Bayani Kafin Yadawa',
    'A quick routine that helps you stop false news from spreading through your group chats.',
    'Wata hanya mai sauƙi da za ta taimaka maka ka hana labaran ƙarya yaɗuwa a rukunin saƙonninka.',
    'Most false information spreads because good people share it without checking. You can break the chain in under two minutes.

The 5-step check:
1. PAUSE. Do not forward on emotion. Forwarding is easy; undoing damage is not.
2. CHECK THE SOURCE. Search the exact headline. If only one strange website has it, be careful.
3. LOOK FOR THE ORIGINAL. Reverse-search images using an image search tool to see if a photo is old or from another country.
4. CONSULT RELIABLE SOURCES. Compare with established news organisations, fact-checkers, and official government or agency pages.
5. ASK. If you are not sure, do not forward. Ask a teacher, parent or a trusted adult.

Red flags that a message is likely false:
- "Forward this to everyone" or "Share before it is deleted."
- No author, no date, no source.
- ALL CAPITALS and many exclamation marks!!!
- It makes one group of people look evil and asks you to hate them.
- It uses a real logo but a strange web address.

Being a fact-checker for your family and friends is a powerful way to keep everyone safe.',
    'Yawancin bayanan ƙarya suna yaɗuwa ne domin mutane nagari suna yada su ba tare da bincike ba. Za ka iya katse sarkar cikin ƙasa da minti biyu.

Bincike mai matakai 5:
1. KA TSAYA. Kar ka yada bisa motsin rai. Yadawa abu ne mai sauƙi; gyara barna ba haka ba.
2. KA DUBA TUSHEN. Ka nemi ainihin kanun labari. Idan wani shafi mai ban mamaki ne kaɗai ke da shi, ka yi hankali.
3. KA NEMI NA ASALI. Ka yi amfani da kayan aikin neman hoto don gano ko hoton tsoho ne ko na wata ƙasa.
4. KA TUNTUBI KAFOFIN AMINCI. Ka kwatanta da kafofin labarai da aka kafa, masu tabbatar da gaskiya, da shafukan gwamnati ko hukumomi na hukuma.
5. KA TAMBAYA. Idan ba ka tabbata ba, kar ka yada. Ka tambayi malami, iyaye ko babban mutum da ka amince da shi.

Alamomin da ke nuna saƙon ƙarya ne:
- "Ka tura wa kowa" ko "Ka yada kafin a goge shi."
- Babu marubuci, babu kwanan wata, babu tushe.
- MANYAN HARUFFA da alamun motsin rai da yawa!!!
- Yana nuna wata ƙungiyar mutane a matsayin miyagu kuma yana neman ka ƙi su.
- Yana amfani da tambarin gaskiya amma adireshin yanar gizo mai ban mamaki.

Kasancewa mai tabbatar da gaskiya ga iyalinka da abokanka hanya ce mai ƙarfi ta kiyaye lafiyar kowa.',
    3, 60, 1
)
ON DUPLICATE KEY UPDATE
    title_en = VALUES(title_en),
    title_ha = VALUES(title_ha),
    summary_en = VALUES(summary_en),
    summary_ha = VALUES(summary_ha),
    body_en = VALUES(body_en),
    body_ha = VALUES(body_ha),
    reading_minutes = VALUES(reading_minutes),
    sort_order = VALUES(sort_order),
    is_published = VALUES(is_published);
