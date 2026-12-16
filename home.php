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
        <section>
            <h2>Ustawienia</h2>
            <p>
                <label for="limit-czasu">Limit czasu wykonania kodu zadania:</label>
                <input type="number" id="limit-czasu" min="1" max="60" value="5"> s <br>
                Jeśli sprawdzanie zadania potrwa dłużej, zostanie przerwane z błędem przekroczenia czasu (np. przy pętli nieskończonej).
            </p>
            <p>
                <label><input type="checkbox" role="switch" class="toggle" id="pokaz-czas"> Pokazuj czas wykonania kodu przy sprawdzaniu zadania</label>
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
    })();
</script>
