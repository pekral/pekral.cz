---
date: 2026-02-04
description: S AI zvládnu víc práce, ale bez jasného postupu a lidského dohledu se mi výsledek snadno vymkne z rukou. Jak používám Cursor a Claude, k čemu jsou mi pravidla pro AI a proč pořád dělám code review.
---

# Vibe coding s AI – dobrý sluha, špatný pán? Jak to vidím a jak pracuji

Když se řekne „vibe coding s AI“, někdo si možná představí programátora, který počítači řekne „udělej mi aplikaci“ a ta se jako mávnutím proutku objeví. V praxi to vypadá trochu jinak. Zažívám to denně.

Dnes je z čeho vybírat. **Cursor** je editor postavený kolem generativních agentů, **Claude Code** je agent pro práci s kódem v příkazové řádce a **Google Antigravity** je vývojové prostředí, ve kterém hrají hlavní roli agenti. **OpenAI Codex** se postupně dostává do editorů i do prostředí CI/CD.

## Začínám jako u každého jiného projektu

Nejdřív dostanu nebo sám sepíšu zadání. Co vlastně potřebujeme vytvořit? Pak si v režimu plánování nechám krok za krokem rozepsat, jak bude AI postupovat a co udělá.

Bez jasného plánu AI taky něco vyprodukuje. S kvalitou už je to horší.

## S pravidly pro AI to najednou dává smysl

Generovat kód bez pravidel je jako poslat výpravu do terénu bez mapy. Možná něco najde, ale bude v tom velký kus náhody.

Proto mám pro AI pravidla, která určují styl, architekturu, konvence a požadavky na kvalitu výstupu. Udržuji je jako open source na [github.com/pekral/cursor-rules](https://github.com/pekral/cursor-rules). Na konzistenci a použitelnosti vygenerovaného kódu je to znát.

## S čím mi vibe coding pomáhá

Samotný vývoj pak probíhá ve třech krocích.

1. AI vygeneruje kód podle pravidel.
2. Proběhne kontrola kvality včetně linteru, testů a měření pokrytí.
3. Model opravuje chyby a postupně vylepšuje výsledek, dokud nový kód nedosáhne požadovaného pokrytí testy.

Práci rozděluji mezi několik modelů.

- **Opus** píše kód.
- **Codex** kontroluje kód a připravuje dokumentaci.
- **ChatGPT** mi pomáhá ujasnit a zpřesnit zadání.

Pořád si ale musím rozmyslet, čeho chci dosáhnout, a zkontrolovat, jestli tomu výsledek odpovídá.

## Proč si kód pořád procházím sám

Rád říkám, že *AI je dobrý sluha, ale špatný pán.* Kód si dál čtu, opravuji, co je potřeba, a výsledek testuji.

Na code review mám nastaveného i agenta. Zatímco si změny procházím já, on je souběžně kontroluje podle mých pravidel. Dostanu tak další zpětnou vazbu. Osvědčilo se mi to hlavně u drobných odchylek a chyb, které se díky tomu nedostanou do produkce.

## Kolik taková práce stojí

Když necháte souběžně a nepřetržitě pracovat několik modelů a agentů, vyjde to draho. Generování kódu, testování, code review i měření pokrytí stojí čas a peníze.

V nadšení kolem AI se snadno zapomíná, že někdy je rychlejší a výhodnější napsat kus kódu ručně, než ho pořád dokola ladit s modelem.

## AI používám denně a s rozmyslem

Práce s AI už patří k mému běžnému dni. Nejvíc se mi osvědčuje u opakovaných úkolů a při refaktoringu. U některých úprav ale stihnu práci dokončit sám, zatímco si agent ještě zjišťuje souvislosti.

S AI se dobře vymýšlejí řešení a stavějí prototypy. O tom, jestli je kód připravený na provoz, pořád rozhoduje člověk.

---

## Stručně řečeno

Vibe coding mění způsob, jakým vyvíjíme software. S nástroji jako Cursor, Claude Code, Antigravity nebo Codex zvládneme podstatně víc práce. Bez promyšleného postupu, jasných pravidel a lidské kontroly se ale výsledek může rychle vymknout z rukou.

Používejte AI s rozmyslem.

---

*[Původní článek na LinkedInu](https://www.linkedin.com/pulse/vibe-coding-ai-dobr%C3%BD-sluha-%C5%A1patn%C3%BD-p%C3%A1n-m%C5%AFj-dne%C5%A1n%C3%AD-n%C3%A1zor-petr-kr%C3%A1l-u35pe/)*
