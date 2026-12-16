<?php require_once 'randomByUsername.php'?>
<?php require_once __DIR__ . '/dostep_lokalny.php'?>
<?php
    for ($i = 1; $i <= 6; $i++) {
        echo "<section id=\"zadanie$i\">
        <h2>Zadanie $i</h2>";
        include __DIR__ . "/tematy/$src/tresc/zadanie${i}_opis.php";
        echo "<button class=\"check-task-btn\" data-task=\"$i\">Sprawdź zadanie</button>";
        echo "<div class=\"solution-container\" id=\"wynik-zad$i\"></div>";
        echo "<br><button class=\"show-code-btn\" data-task=\"$i\">Wyświetl kod</button><div id='code$i' class='resize-code-container'></div>";
        echo '</section>';
    }
?>
<script defer>
    const srcPath = <?= json_encode($src) ?>;
    // limit czasu wykonania kodu zadania ustawiany na stronie głównej
    const limitCzasu = Number(localStorage.getItem('limitCzasu')) || 5;
    const pokazCzas = localStorage.getItem('pokazCzas') === 'true';
    // kod zadania w edytorze Monaco, sprawdzany zamiast pliku (ustawienie ze strony głównej)
    const edytowalnyKod = localStorage.getItem('edytowalnyKod') === 'true';
    // spoza komputera z serwerem edytor służy tylko do podglądu, sprawdzany jest plik (serwer też to wymusza)
    const dostepLokalny = <?= json_encode(dostep_lokalny()) ?>;
    const edytory = {};

    // dane wysyłane przy sprawdzaniu: formularz zadania i/lub kod z edytora
    function daneZadania(taskNumber) {
        // jeśli zadanie ma formularz wysyłający do pliku rozwiązania, przekazujemy jego dane
        const form = [...document.querySelectorAll(`#zadanie${taskNumber} form`)]
            .find(f => f.getAttribute('action')?.endsWith(`rozwiazania/zadanie${taskNumber}.php`));
        const edytor = dostepLokalny ? edytory[taskNumber] : undefined;
        if (!edytor) {
            return { parametry: '', opcje: form ? { method: 'POST', body: new FormData(form) } : undefined };
        }
        const body = form ? new FormData(form) : new FormData();
        body.append('__kod_edytora', edytor.getValue());
        const nadpisz = localStorage.getItem('nadpisujKod') || 'nigdy';
        return {
            parametry: `&nadpisz=${nadpisz}` + (form ? '&formularz=1' : ''),
            opcje: { method: 'POST', body }
        };
    }

    function formatujCzas(ms) {
        return ms < 1000 ? `${ms.toFixed(2)} ms` : `${(ms / 1000).toFixed(2)} s`;
    }

    function updateProgressBar() {
        const doneCount = document.querySelectorAll('nav ul li.done').length;
        const progressBar = document.querySelector('nav progress');
        if (progressBar) {
            animateProgress(progressBar, doneCount);
        }
    }

    function loadSavedProgress() {
        const navButtons = document.querySelectorAll('nav ul li');
        navButtons.forEach((button, i) => {
            if (localStorage.getItem(`${srcPath}_zadanie${i + 1}`) === 'true') {
                button.classList.add('done');
            }
        });
        const progressBar = document.querySelector('nav progress');
        if (progressBar) {
            progressBar.value = document.querySelectorAll('nav ul li.done').length;
        }
        odswiezWymaganeZadania();
    }

    // pokazuje treść zadania, gdy wszystkie zadania z data-zadania są zaliczone
    function odswiezWymaganeZadania() {
        const navButtons = document.querySelectorAll('nav ul li');
        document.querySelectorAll('.wymaga-zadan').forEach(el => {
            const zrobione = el.dataset.zadania.split(',')
                .every(n => navButtons[n - 1]?.classList.contains('done'));
            el.classList.toggle('odblokowane', zrobione);
        });
    }
    loadSavedProgress();

    function updateLocalStorage() {
        let buttons = document.querySelectorAll('nav ul li');
        for (let i = 0; i < buttons.length; i++) {
            const key = `${srcPath}_zadanie${i + 1}`;
            localStorage.removeItem(i + 'exercise');
            if (buttons[i].classList.contains('done')) {
                if (localStorage.getItem(key) !== 'true') {
                    buttons[i].classList.add('changed');
                }
                localStorage.setItem(key, 'true');
            } else {
                localStorage.setItem(key, 'false');
            }
        }
        updateSidebarProgress();
        odswiezWymaganeZadania();
    }

    async function runSingleTest(taskNumber) {
        if (!srcPath) {
            console.error('Brak parametru src w URL');
            return;
        }

        try {
            const { parametry, opcje } = daneZadania(taskNumber);
            const response = await fetch(`test_runner.php?temat=${encodeURIComponent(srcPath)}&i=${taskNumber}&limit=${limitCzasu}${parametry}`, opcje);
            if (!response.ok) {
                throw new Error(`HTTP error ${response.status}`);
            }
            const text = await response.text();
            let data;
            try {
                data = JSON.parse(text);
            } catch (parseError) {
                throw new Error('invalid JSON from server: ' + text);
            }

            const container = document.getElementById(`wynik-zad${taskNumber}`);
            if (!container) return;

            if (data.komunikaty && data.komunikaty.length > 0) {
                container.innerHTML = data.komunikaty.join('<br>');
            } else {
                container.innerHTML = data.poprawne ? 'Zadanie wykonane poprawnie' : 'Zadanie zawiera błędy';
            }

            if (data.output && data.output.trim() !== "") {
                container.innerHTML += "<br><strong>Output:</strong><br>" + data.output;
            }

            if (pokazCzas && typeof data.czas === 'number') {
                container.innerHTML += `<br><strong>Czas wykonania kodu:</strong> ${formatujCzas(data.czas)}`;
            }

            const navButtons = document.querySelectorAll('nav ul li');
            const button = navButtons[taskNumber - 1];
            if (button) {
                if (data.poprawne) {
                    button.classList.remove('failed');
                    button.classList.add('done');
                } else {
                    markTaskFailed(taskNumber);
                }
            }

            updateProgressBar();
            updateLocalStorage();
        } catch (error) {
            console.error(`Błąd przy ładowaniu zadania ${taskNumber}:`, error);
            const container = document.getElementById(`wynik-zad${taskNumber}`);
            if (container) {
                let result = await runCode(srcPath, taskNumber);
                container.innerHTML = 'Błąd przy ładowaniu wyniku<br>' + result;
            }
            markTaskFailed(taskNumber);
            updateProgressBar();
            updateLocalStorage();
        }
    }

    function markTaskFailed(taskNumber) {
        const button = document.querySelectorAll('nav ul li')[taskNumber - 1];
        if (!button) return;
        button.classList.remove('done', 'changed', 'failed');
        void button.offsetWidth;
        button.classList.add('failed');
        button.addEventListener('animationend', () => button.classList.remove('failed'), { once: true });
    }

    // przełącza wyświetlanie kodu zadania; ukrycie zamyka edytor, więc sprawdzany jest znowu plik
    async function showCode(taskNumber, button) {
        const codeElement = document.querySelector('#code' + taskNumber);
        if (button.classList.contains('kod-widoczny')) {
            edytory[taskNumber]?.dispose();
            delete edytory[taskNumber];
            codeElement.innerHTML = '';
            button.classList.remove('kod-widoczny');
            button.textContent = 'Wyświetl kod';
            return;
        }
        button.classList.add('kod-widoczny');
        button.textContent = 'Ukryj kod';

        if (edytowalnyKod) {
            const response = await fetch(`showcode.php?temat=${encodeURIComponent(srcPath)}&i=${taskNumber}&surowy=1`);
            const kod = await response.text();
            codeElement.innerHTML = '<div class="edytor-kodu"></div>';
            const edytor = await utworzEdytor(codeElement.firstChild, kod, { readOnly: !dostepLokalny });
            // kod mógł zostać ukryty w trakcie ładowania edytora
            if (!button.classList.contains('kod-widoczny')) {
                edytor.dispose();
                return;
            }
            edytor.addCommand(monaco.KeyMod.CtrlCmd | monaco.KeyCode.Enter, () => runSingleTest(taskNumber));
            edytory[taskNumber] = edytor;
            return;
        }

        const response = await fetch(`showcode.php?temat=${encodeURIComponent(srcPath)}&i=${taskNumber}`);
        codeElement.innerHTML = await response.text();
        Prism.highlightAllUnder(codeElement);
    }


    async function runCode(src, i) {
        const kod = dostepLokalny ? edytory[i]?.getValue() : undefined;
        const response = await fetch(`runcode.php?temat=${encodeURIComponent(src)}&i=${i}&limit=${limitCzasu}`,
            kod !== undefined ? { method: 'POST', body: new URLSearchParams({ __kod_edytora: kod }) } : undefined);
        const text = await response.text();
        return text;
    }

    async function loadTestResults() {
        if (!srcPath) {
            console.error('Brak parametru src w URL');
            return;
        }

        for (let i = 1; i <= 6; i++) {
            await runSingleTest(i);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.check-task-btn').forEach(button => {
            button.addEventListener('click', function () {
                const taskNumber = parseInt(this.getAttribute('data-task'));
                runSingleTest(taskNumber);
            });
        });
        document.querySelectorAll('.show-code-btn').forEach(button => {
            button.addEventListener('click', function () {
                const taskNumber = parseInt(this.getAttribute('data-task'));
                showCode(taskNumber, this);
            });
        });
        const runAllButton = document.getElementById('run-all-tests');
        if (runAllButton) {
            runAllButton.addEventListener('click', loadTestResults);
        }
    });
</script>