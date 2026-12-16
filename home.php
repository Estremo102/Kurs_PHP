<?php
    require_once __DIR__ . '/dostep_lokalny.php';
    $tematy = include __DIR__ . '/config/tematy.php';
    $srcList = [];
    foreach ($tematy as $links) {
        foreach ($links as $t) {
            $srcList[] = $t['src'];
        }
    }
    $zadaniaNaTemat = 6;
?>
    <main>
        <section>
            <p>Witaj w kursie programowania w języku PHP.</p>
            <p class="course-progress">
                Twój postęp w kursie:
                <progress id="course-progress" value="0" max="<?= count($srcList) * $zadaniaNaTemat ?>"></progress>
                <span id="course-progress-text"></span>
            </p>
        </section>
        <section id="piaskownica">
            <h2>Piaskownica PHP</h2>
            <p>Napisz dowolny kod PHP i uruchom go przyciskiem lub skrótem Ctrl+Enter. Kod zapisuje się automatycznie w przeglądarce.</p>
            <div id="edytor-kodu" class="edytor-kodu"></div>
            <button class="check-task-btn" id="uruchom-kod">Uruchom kod</button>
            <div class="solution-container" id="wynik-piaskownicy"></div>
        </section>
        <section>
            <h2>Ustawienia</h2>
            <h3>Pomiar czasu</h3>
            <p>
                <label for="limit-czasu">Limit czasu wykonania kodu zadania:</label>
                <input type="number" id="limit-czasu" min="1" max="60" value="5"> s <br>
                Jeśli sprawdzanie zadania potrwa dłużej, zostanie przerwane z błędem przekroczenia czasu (np. przy pętli nieskończonej).
            </p>
            <p>
                <label><input type="checkbox" role="switch" class="toggle" id="pokaz-czas"> Pokazuj czas wykonania kodu przy sprawdzaniu zadania</label>
            </p>
            <h3>Okno wyniku</h3>
            <p>
                <label><input type="checkbox" role="switch" class="toggle" id="lamanie-linii"> Łam długie linie w oknie wyniku</label><br>
                Gdy wyłączone, zbyt długie linie można przewinąć w poziomie.
            </p>
            <p>
                <label><input type="checkbox" role="switch" class="toggle" id="ogranicz-wysokosc-wyniku"> Ogranicz wysokość okna wyniku</label><br>
                <label for="wysokosc-wyniku">Maksymalna wysokość:</label>
                <input type="number" id="wysokosc-wyniku" min="10" max="500" value="100"> % wysokości ekranu (vh)<br>
                Dłuższy wynik można przewinąć w oknie.
            </p>
            <h3>Zadania</h3>
            <p>
                <label><input type="checkbox" role="switch" class="toggle" id="edytowalny-kod"> Wyświetlaj kod zadania w edytorze i sprawdzaj kod z edytora</label><br>
                Po kliknięciu „Wyświetl kod” kod zadania otworzy się w edytorze, a „Sprawdź zadanie” sprawdzi kod z edytora zamiast z pliku.
            </p>
            <p>
                <label for="nadpisuj-kod">Nadpisuj kod w pliku zadania po sprawdzeniu:</label>
                <select id="nadpisuj-kod">
                    <option value="nigdy">nigdy</option>
                    <option value="poprawne">gdy zadanie przechodzi testy</option>
                    <option value="zawsze">zawsze</option>
                </select>
                <span id="nadpisuj-kod-info"></span>
            </p>
            <h3>Edytor kodu</h3>
            <p>
                <label for="motyw-piaskownicy">Motyw edytora kodu (piaskownica i zadania):</label>
                <select id="motyw-piaskownicy">
                    <option value="vs-dark">Ciemny</option>
                    <option value="vs">Jasny</option>
                    <option value="hc-black">Wysoki kontrast - ciemny</option>
                    <option value="hc-light">Wysoki kontrast - jasny</option>
                </select>
            </p>
        </section>
    </main>
<script>
    const dostepLokalny = <?= json_encode(dostep_lokalny()) ?>;

    (function () {
        const tematy = <?= json_encode($srcList) ?>;
        const zadaniaNaTemat = <?= $zadaniaNaTemat ?>;
        const total = tematy.length * zadaniaNaTemat;
        let done = 0;
        tematy.forEach(src => {
            for (let i = 1; i <= zadaniaNaTemat; i++) {
                if (localStorage.getItem(`${src}_zadanie${i}`) === 'true') {
                    done++;
                }
            }
        });
        document.getElementById('course-progress').value = done;
        const percent = total ? Math.round(done / total * 100) : 0;
        document.getElementById('course-progress-text').textContent = `${done} / ${total} zadań (${percent}%)`;
    })();

    (function () {
        const pole = document.getElementById('limit-czasu');
        pole.value = Number(localStorage.getItem('limitCzasu')) || 5;
        pole.addEventListener('change', () => {
            const limit = Math.min(Math.max(Math.round(Number(pole.value)) || 5, 1), 60);
            pole.value = limit;
            localStorage.setItem('limitCzasu', limit);
        });

        const pokazCzas = document.getElementById('pokaz-czas');
        pokazCzas.checked = localStorage.getItem('pokazCzas') === 'true';
        pokazCzas.addEventListener('change', () => {
            localStorage.setItem('pokazCzas', pokazCzas.checked);
        });

        const lamanieLinii = document.getElementById('lamanie-linii');
        lamanieLinii.checked = localStorage.getItem('lamanieLinii') === 'true';
        lamanieLinii.addEventListener('change', () => {
            localStorage.setItem('lamanieLinii', lamanieLinii.checked);
            document.documentElement.classList.toggle('lamanie-linii', lamanieLinii.checked);
        });

        const ograniczWysokosc = document.getElementById('ogranicz-wysokosc-wyniku');
        const wysokoscWyniku = document.getElementById('wysokosc-wyniku');
        ograniczWysokosc.checked = localStorage.getItem('ograniczWysokoscWyniku') !== 'false';
        wysokoscWyniku.value = Number(localStorage.getItem('wysokoscWyniku')) || 100;

        function zastosujWysokoscWyniku() {
            const wysokosc = Math.min(Math.max(Math.round(Number(wysokoscWyniku.value)) || 100, 10), 500);
            wysokoscWyniku.value = wysokosc;
            wysokoscWyniku.disabled = !ograniczWysokosc.checked;
            localStorage.setItem('ograniczWysokoscWyniku', ograniczWysokosc.checked);
            localStorage.setItem('wysokoscWyniku', wysokosc);
            document.documentElement.style.setProperty('--wynik-max-wysokosc',
                ograniczWysokosc.checked ? `${wysokosc}vh` : 'none');
        }
        ograniczWysokosc.addEventListener('change', zastosujWysokoscWyniku);
        wysokoscWyniku.addEventListener('change', zastosujWysokoscWyniku);
        zastosujWysokoscWyniku();

        const edytowalnyKod = document.getElementById('edytowalny-kod');
        edytowalnyKod.checked = localStorage.getItem('edytowalnyKod') === 'true';
        edytowalnyKod.addEventListener('change', () => {
            localStorage.setItem('edytowalnyKod', edytowalnyKod.checked);
            odswiezNadpisywanie();
        });

        // nadpisywanie plików tylko z edytora i tylko na komputerze z serwerem (serwer też to sprawdza)
        const nadpisujKod = document.getElementById('nadpisuj-kod');
        const nadpisujKodInfo = document.getElementById('nadpisuj-kod-info');
        nadpisujKod.value = localStorage.getItem('nadpisujKod') || 'nigdy';
        nadpisujKod.addEventListener('change', () => {
            localStorage.setItem('nadpisujKod', nadpisujKod.value);
        });

        function odswiezNadpisywanie() {
            const zablokowane = !dostepLokalny || !edytowalnyKod.checked;
            nadpisujKod.disabled = zablokowane;
            if (zablokowane) {
                nadpisujKod.value = 'nigdy';
                localStorage.setItem('nadpisujKod', 'nigdy');
            }
            nadpisujKodInfo.textContent = !dostepLokalny ? '(dostępne tylko na localhost)'
                : !edytowalnyKod.checked ? '(włącz wyświetlanie kodu w edytorze, aby zmienić)' : '';
        }
        odswiezNadpisywanie();

        const motyw = document.getElementById('motyw-piaskownicy');
        const zapisanyMotyw = localStorage.getItem('motywPiaskownicy');
        if ([...motyw.options].some(o => o.value === zapisanyMotyw)) {
            motyw.value = zapisanyMotyw;
        }
        motyw.addEventListener('change', () => {
            localStorage.setItem('motywPiaskownicy', motyw.value);
            // edytor może się jeszcze ładować z CDN, wtedy motyw zostanie odczytany przy jego tworzeniu
            if (window.monaco) {
                monaco.editor.setTheme(motyw.value);
            }
        });
    })();

    // utworzEdytor pochodzi ze script.js, który ładuje się z defer
    document.addEventListener('DOMContentLoaded', function () {
        const przycisk = document.getElementById('uruchom-kod');
        const wynik = document.getElementById('wynik-piaskownicy');
        let edytor;

        function formatujCzas(ms) {
            return ms < 1000 ? `${ms.toFixed(2)} ms` : `${(ms / 1000).toFixed(2)} s`;
        }

        async function uruchom() {
            if (!edytor || przycisk.disabled) return;
            // ustawienia czytane przy każdym uruchomieniu, bo można je zmienić bez odświeżania strony
            const limitCzasu = Number(localStorage.getItem('limitCzasu')) || 5;
            const pokazCzas = localStorage.getItem('pokazCzas') === 'true';
            const dane = new FormData();
            dane.append('kod', edytor.getValue());

            przycisk.disabled = true;
            wynik.textContent = 'Uruchamianie...';
            try {
                const response = await fetch(`uruchom_kod.php?limit=${limitCzasu}`, { method: 'POST', body: dane });
                if (!response.ok) {
                    throw new Error(`HTTP error ${response.status}`);
                }
                const data = await response.json();
                wynik.innerHTML = data.komunikaty.join('<br>');
                if (data.output && data.output.trim() !== '') {
                    wynik.innerHTML += (wynik.innerHTML ? '<br>' : '') + '<strong>Output:</strong><br>' + data.output;
                }
                if (pokazCzas && typeof data.czas === 'number') {
                    wynik.innerHTML += `<br><strong>Czas wykonania kodu:</strong> ${formatujCzas(data.czas)}`;
                }
            } catch (error) {
                console.error('Błąd przy uruchamianiu kodu:', error);
                wynik.innerHTML = '<span class="error">Błąd przy uruchamianiu kodu</span>';
            } finally {
                przycisk.disabled = false;
            }
        }

        // spoza komputera z serwerem piaskownica jest zablokowana (serwer też odrzuca kod)
        if (!dostepLokalny) {
            przycisk.disabled = true;
            wynik.innerHTML = '<span class="error">Piaskownica działa tylko na komputerze, na którym uruchomiony jest kurs (localhost)</span>';
        }

        utworzEdytor(document.getElementById('edytor-kodu'),
            localStorage.getItem('piaskownicaKod') ?? '<?= '<?php' ?>\n\necho "Witaj świecie!";\n',
            { readOnly: !dostepLokalny }
        ).then(e => {
            edytor = e;
            edytor.onDidChangeModelContent(() => {
                localStorage.setItem('piaskownicaKod', edytor.getValue());
            });
            edytor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.Enter, uruchom);
        });
        przycisk.addEventListener('click', uruchom);
    });
</script>
