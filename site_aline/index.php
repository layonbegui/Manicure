<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="Especialista em Unhas e Sobrancelhas em Ubiratã. Agende seu horário com Aline Raquel para manicure e design de sobrancelhas profissional.">
    <meta name="keywords" content="manicure Ubiratã, design de sobrancelhas Ubiratã, unhas Aline Raquel, unhas quadradas, design na cera">
    
    <title>Aline Raquel Esteticista - Unhas e Sobrancelhas em Ubiratã</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }
        .bg-nude { background-color: #fdf5f2; }
        .text-gold { color: #b89166; }
        .btn-gold { background-color: #b89166; color: white; transition: 0.3s; }
        .btn-gold:hover { background-color: #a37f58; transform: translateY(-2px); }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-white text-gray-800">

    <header class="bg-nude py-16 px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Aline Raquel Marins</h1>
        <p class="text-xl text-gold mb-4 italic font-semibold">Beleza Natural e Olhar Marcante</p>
        <p class="text-lg mb-8 max-w-2xl mx-auto italic text-gray-600">Especialista em design de sobrancelhas e formatos técnicos em unhas naturais em Ubiratã. Sem gel, com muita arte.</p>
        <a href="#agendamento" class="btn-gold px-8 py-3 rounded-full font-semibold shadow-lg">Agendar meu Horário</a>
    </header>

    <section class="py-12 px-6 bg-gray-50">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-md border-t-4 border-[#b89166]">
                <h3 class="text-2xl font-bold mb-4 text-gold">Unhas & Nail Art</h3>
                <ul class="space-y-3 text-sm">
                    <li>✨ <strong>Formatos:</strong> Quadrada, Amendoada, Stiletto e Bailarina.</li>
                    <li>🎨 <strong>Esmaltação:</strong> Tradicional com cutilagem impecável.</li>
                    <li>🖌️ <strong>Exclusivo:</strong> Nail art feita à mão livre.</li>
                </ul>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md border-t-4 border-[#b89166]">
                <h3 class="text-2xl font-bold mb-4 text-gold">Design de Sobrancelhas</h3>
                <ul class="space-y-3 text-sm">
                    <li>📐 <strong>Técnicas:</strong> Remoção na Pinça ou na Cera.</li>
                    <li>🌿 <strong>Com Henna:</strong> Para um preenchimento marcante.</li>
                    <li>👁️ <strong>Sem Henna:</strong> Design clássico e natural.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-16 px-6 bg-white text-center">
        <h2 class="text-3xl font-bold mb-8 text-gold">Meu Portfólio</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-6xl mx-auto">
            <img src="img/unha1.png" class="rounded-lg shadow-lg hover:scale-105 transition duration-500 cursor-pointer h-64 w-full object-cover">
            <img src="img/unha2.png" class="rounded-lg shadow-lg hover:scale-105 transition duration-500 cursor-pointer h-64 w-full object-cover">
            <img src="img/unha3.png" class="rounded-lg shadow-lg hover:scale-105 transition duration-500 cursor-pointer h-64 w-full object-cover">
            <img src="img/unha4.png" class="rounded-lg shadow-lg hover:scale-105 transition duration-500 cursor-pointer h-64 w-full object-cover">
        </div>
    </section>

    <section id="agendamento" class="py-16 bg-nude px-6 text-center">
        <form action="processa.php" method="POST" class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-2xl space-y-4">
            <h2 class="text-2xl font-bold text-gold">Agende sua Sessão</h2>
            
            <div class="text-left">
                <label class="block text-sm font-bold mb-1">Seu Nome Completo:</label>
                <input type="text" name="nome" required class="w-full p-3 border rounded-lg" placeholder="Ex: Maria Silva">
            </div>

            <div class="text-left">
                <label class="block text-sm font-bold mb-1">Seu WhatsApp:</label>
                <input type="text" name="telefone" required class="w-full p-3 border rounded-lg" placeholder="(44) 99999-0000">
            </div>

            <div class="text-left">
                <label class="block text-sm font-bold mb-1">Escolha o Serviço:</label>
                <select name="servico" class="w-full p-3 border rounded-lg">
                    <option value="Unhas: Quadrada/Amendoada/Stiletto/Bailarina">Unhas (Formatos Técnicos)</option>
                    <option value="Sobrancelha: Com Henna (Pinça/Cera)">Sobrancelha COM Henna (Pinça ou Cera)</option>
                    <option value="Sobrancelha: Sem Henna (Pinça/Cera)">Sobrancelha SEM Henna (Pinça ou Cera)</option>
                    <option value="Combo: Unha + Sobrancelha">Combo Completo</option>
                </select>
            </div>

            <button type="submit" class="w-full btn-gold py-4 rounded-full font-bold uppercase tracking-widest">
                Confirmar e Agendar
            </button>
        </form>
    </section>

    <footer class="py-6 bg-nude text-center text-sm text-gray-500">
        &copy; 2026 - Aline Raquel Marins | Atendimento em Ubiratã
    </footer>

    <script>
        document.querySelector('form').addEventListener('submit', () => {
            Swal.fire({
                title: 'Aguarde...',
                text: 'Estamos processando seu agendamento.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        });