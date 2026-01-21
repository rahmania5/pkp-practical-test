// No.2 Function to calculate factorial
function factorial(n) {
    if (n === 0 || n === 1) return 1;
    let result = 1;
    for (let i = 2; i <= n; i++) {
        result *= i;
    }
    return result;
}

function handleCalculation() {
    const input = document.getElementById('numberInput').value;
    const resultEl = document.getElementById('result');

    if (input === "" || input < 0) {
        resultEl.textContent = "Masukkan angka valid (tidak negatif dan tidak kosong)";
        return;
    }

    const num = parseInt(input);
    resultEl.textContent = `Hasil faktorial dari ${num} adalah ${factorial(num)}`;
}

document.getElementById('calculateBtn')
        .addEventListener('click', handleCalculation);
