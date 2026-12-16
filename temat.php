<?php require_once 'randomByUsername.php'?>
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
            // jeśli zadanie ma formularz wysyłający do pliku rozwiązania, przekazujemy jego dane
            const form = [...document.querySelectorAll(`#zadanie${taskNumber} form`)]
                .find(f => f.getAttribute('action')?.endsWith(`rozwiazania/zadanie${taskNumber}.php`));
            const response = await fetch(`test_runner.php?temat=${encodeURIComponent(srcPath)}&i=${taskNumber}&limit=${limitCzasu}`,
                form ? { method: 'POST', body: new FormData(form) } : undefined);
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

    async function showCode(taskNumber) { 
        const response = await fetch(`showcode.php?temat=${encodeURIComponent(srcPath)}&i=${taskNumber}`);
        const text = await response.text();
        const codeElement = document.querySelector('#code' + taskNumber);
        codeElement.innerHTML = text;
        Prism.highlightAllUnder(codeElement);
    }


    async function runCode(src, i) {
        const response = await fetch(`runcode.php?temat=${encodeURIComponent(src)}&i=${i}&limit=${limitCzasu}`);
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
                showCode(taskNumber);
            });
        });
        const runAllButton = document.getElementById('run-all-tests');
        if (runAllButton) {
            runAllButton.addEventListener('click', loadTestResults);
        }
    });
</script>