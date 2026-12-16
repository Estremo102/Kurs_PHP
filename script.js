// wspólne ładowanie edytora Monaco (piaskownica na stronie głównej i edytowalny kod zadań)
const monacoUrl = 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.52.2/min/vs';
let monacoPromise;

function zaladujMonaco() {
    monacoPromise ??= new Promise((resolve, reject) => {
        const loader = document.createElement('script');
        loader.src = `${monacoUrl}/loader.min.js`;
        loader.onload = () => {
            require.config({ paths: { vs: monacoUrl } });
            require(['vs/editor/editor.main'], () => resolve(monaco), reject);
        };
        loader.onerror = reject;
        document.head.appendChild(loader);
    });
    return monacoPromise;
}

async function utworzEdytor(element, kod, opcje = {}) {
    await zaladujMonaco();
    return monaco.editor.create(element, {
        value: kod,
        language: 'php',
        theme: localStorage.getItem('motywPiaskownicy') || 'vs-dark',
        automaticLayout: true,
        minimap: { enabled: false },
        fontSize: 14,
        scrollBeyondLastLine: false,
        ...opcje
    });
}
