<?php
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
            <h3>Piaskownica</h3>
            <p>
                <label for="motyw-piaskownicy">Motyw edytora w piaskownicy:</label>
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

    (function () {
        const monacoUrl = 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.52.2/min/vs';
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

        const loader = document.createElement('script');
        loader.src = `${monacoUrl}/loader.min.js`;
        loader.onload = () => {
            require.config({ paths: { vs: monacoUrl } });
            require(['vs/editor/editor.main'], function () {
                edytor = monaco.editor.create(document.getElementById('edytor-kodu'), {
                    value: localStorage.getItem('piaskownicaKod') ?? '<?= '<?php' ?>\n\necho "Witaj świecie!";\n',
                    language: 'php',
                    theme: document.getElementById('motyw-piaskownicy').value,
                    automaticLayout: true,
                    minimap: { enabled: false },
                    fontSize: 14,
                    scrollBeyondLastLine: false
                });
                edytor.onDidChangeModelContent(() => {
                    localStorage.setItem('piaskownicaKod', edytor.getValue());
                });
                edytor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.Enter, uruchom);
            });
        };
        document.head.appendChild(loader);
        przycisk.addEventListener('click', uruchom);
    })();
</script>
