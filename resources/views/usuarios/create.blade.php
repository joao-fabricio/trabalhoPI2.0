<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Meu Projeto</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 40%, #ffffff 40%);
            min-height: 100vh;
        }

        .login-card {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0056d2;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="col-md-5 login-card">

        <div class="text-center mb-4">
            <img src="{{ asset('imagens/logo1.0.png') }}" width="90" class="mb-2">
            <h3 class="fw-bold text-primary">Criar Conta</h3>
        </div>

        <!-- Mensagens de erro -->
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Erro!</strong> Verifique os dados enviados.
            </div>
        @endif

        <!-- FORMULÁRIO -->
        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- Nome -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nome Completo</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="nome" class="form-control" placeholder="Seu nome completo" required>
                </div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="seuemail@exemplo.com" required>
                </div>
            </div>

            <!-- Senha -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Senha</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" id="senha" name="senha" class="form-control" placeholder="Digite sua senha" required>
                    <span class="input-group-text" style="cursor:pointer" onclick="toggleSenha()">
                        <i class="bi bi-eye-fill" id="icone"></i>
                    </span>
                </div>
            </div>
            <!-- Confirmar Senha -->
<div class="mb-3">
    <label class="form-label fw-semibold">Confirmar Senha</label>
    <input type="password" name="senha_confirmation" class="form-control" required
           placeholder="Repita sua senha">
</div>


            <!-- Tipo usuário -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Tipo de Usuário</label>
                <select name="tipo" class="form-select" required>
                    <option value="" selected disabled>Selecione...</option>
                    <option value="candidato">Candidato</option>
                    <option value="empresa">Empresa</option>
                    <option value="prestador">Prestador</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <!-- Botão -->
            <button type="submit" class="btn btn-primary w-100 mt-3 fs-5">
                <i class="bi bi-person-check-fill"></i> Registrar
            </button>

        </form>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="text-decoration-none">Já tenho conta</a>
        </div>

    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleSenha() {
    const campo = document.getElementById('senha');
    const icone = document.getElementById('icone');

    if (campo.type === "password") {
        campo.type = "text";
        icone.classList.remove("bi-eye-fill");
        icone.classList.add("bi-eye-slash-fill");
    } else {
        campo.type = "password";
        icone.classList.remove("bi-eye-slash-fill");
        icone.classList.add("bi-eye-fill");
    }
}
</script>

</body>
</html>
