# 📅 Sistema de Reserva de Salas

Este é um projeto de sistema web desenvolvido durante as aulas, focado no gerenciamento e reserva de espaços. O projeto utiliza a arquitetura **MVC (Model-View-Controller)** para garantir uma organização limpa e escalável do código.

> 🚧 **Status do Projeto:** Em desenvolvimento.

---

## 💻 Sobre o Projeto
O sistema permite que usuários visualizem um mapa de salas, verifiquem a disponibilidade em tempo real e realizem agendamentos para datas e horários específicos.

### Principais Funcionalidades:
* **Mapa de Salas:** Visualização detalhada das salas (capacidade, andar e recursos).
* **Autenticação:** Sistema de login e registro com sessões seguras.
* **Gestão de Reservas:** Criação e visualização de reservas próprias.
* **API de Disponibilidade:** Verificação via JSON/AJAX para evitar conflitos de horários.

---

## 🛠️ Tecnologias Utilizadas
* **Backend:** PHP 7+ (PDO, Sessões, Autoload)
* **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
* **Banco de Dados:** MySQL
* **Arquitetura:** MVC Personalizada

---

## 📂 Estrutura de Pastas
```bash
reserva-de-salas/
├── app/
│   ├── Controllers/  # Lógica de controle e rotas
│   ├── Models/       # Interação com o Banco de Dados
│   └── views/        # Templates HTML/PHP
├── assets/           # Arquivos de CSS e JS
├── config/           # Conexão PDO e constantes
├── database/         # Script SQL (schema.sql)
└── index.php         # Ponto de entrada (Router)
