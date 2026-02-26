# 📧 Gerenciador de E-mails

Sistema web desenvolvido em PHP e MySQL para gerenciamento de e-mails internos.

Permite:
- Cadastro de usuários
- Login com autenticação
- Envio de mensagens
- Armazenamento no banco de dados
- Visualização de histórico de e-mails

---

## 🚀 Tecnologias Utilizadas

- PHP
- MySQL
- HTML
- CSS
- Apache (XAMPP)

---

## ⚙️ Como Instalar e Rodar o Projeto

### 1. Instalar o XAMPP
Baixe em:
https://www.apachefriends.org/

Inicie:
- Apache
- MySQL

---

### 2. Colocar o projeto na pasta correta

Copie a pasta do projeto para:

C:\xampp\htdocs\

Deve ficar assim:

C:\xampp\htdocs\gerenciador_email-main

---

### 3. Criar o banco de dados

Acesse:

http://localhost/phpmyadmin

Crie um banco chamado:

gerenciador_emails

---

### 4. Criar as tabelas

Execute este código SQL:

```sql
CREATE TABLE usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE email (
    id INT AUTO_INCREMENT PRIMARY KEY,
    remetente VARCHAR(150) NOT NULL,
    destinatario VARCHAR(150) NOT NULL,
    assunto VARCHAR(255) NOT NULL,
    texto TEXT NOT NULL,
    envio DATETIME NOT NULL,
    usuario_id INT NOT NULL,
    modificado TINYINT(1) DEFAULT 0,
    tipo VARCHAR(50),
    template TEXT,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id)
);

### 5. Rodar o sistema
http://localhost/gerenciador_email-main/public

Autor

William Schramm Barros
GitHub: https://github.com/WillSchramm98
