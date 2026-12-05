create database if not exists belingApartamentos;

use belingApartamentos;

create table if not exists usuario (
    nome varchar(100) not null,
    cpf varchar(11),
    nivel varchar(20),
    senha varchar(50),

    constraint chk_nivel check (nivel IN ('USUARIO', 'ADMINISTRADOR')),
    constraint pk_cpf_usuario primary key (cpf)
);

create table if not exists apartamento (
    id int AUTO_INCREMENT,
    categoria varchar(50) not null,
    numero int not null,
    valor decimal(7,2) not null,
    nome varchar(50) not null,
    localidade varchar(100) not null,
    tipo varchar(7),
    cpf_usuario varchar(11) null,

    constraint pk_id_apartamento primary key (id),
    constraint chk_tipo check (tipo IN ('VENDA', 'ALUGUEL')),
    constraint chk_categoria check (categoria IN ('COMUM', 'LUXO', 'PREMIUM')),
    constraint fk_apartamento_usuario foreign key (cpf_usuario)
        references usuario(cpf)
        on delete restrict
);

