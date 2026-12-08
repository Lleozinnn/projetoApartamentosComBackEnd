drop database if exists belingApartamentos;

create database if not exists belingApartamentos;

use belingApartamentos;

create table if not exists usuario (
    nome varchar(100) not null,
    cpf varchar(11),
    nivel varchar(20),
    senha varchar(255),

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
    disponibilidade varchar(20) not null default 'DISPONIVEL',

    constraint pk_id_apartamento primary key (id),
    constraint chk_tipo check (tipo IN ('VENDA', 'ALUGUEL')),
    constraint chk_categoria check (categoria IN ('COMUM', 'LUXO', 'PREMIUM')),
    constraint chk_disponibilidade check (disponibilidade IN ('DISPONIVEL', 'ALUGADO', 'RESERVADO')),
    constraint fk_apartamento_usuario foreign key (cpf_usuario)
        references usuario(cpf)
        on delete set null
);

-- Atualiza a chave estrangeira também em bancos já criados.
alter table apartamento
    drop foreign key fk_apartamento_usuario,
    add constraint fk_apartamento_usuario foreign key (cpf_usuario)
        references usuario(cpf)
        on delete set null;

-- Usuario Leonardo: senha real de demonstracao = leonardo123
-- Usuario Miltin: senha real de demonstracao = miltin123
insert into usuario (nome, cpf, nivel, senha) values
    ('Leonardo', '11111111111', 'ADMINISTRADOR', 'b912454ffa4389ea1d05cc10d3ea73e5'),
    ('Miltin', '22222222222', 'USUARIO', 'd1359d1fa98cd4bc40a1d553193593e3')
on duplicate key update
    nome = values(nome),
    nivel = values(nivel),
    senha = values(senha);

insert into apartamento (categoria, numero, valor, nome, localidade, tipo, cpf_usuario, disponibilidade) values
    ('COMUM', 101, 1800.00, 'Apartamento Centro 101', 'Centro, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 102, 2100.00, 'Apartamento Camburi 102', 'Jardim Camburi, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 103, 1700.00, 'Apartamento Praia do Canto 103', 'Praia do Canto, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 104, 1600.00, 'Apartamento Bento Ferreira 104', 'Bento Ferreira, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 105, 1900.00, 'Apartamento Jardim da Penha 105', 'Jardim da Penha, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 106, 2300.00, 'Apartamento Praia do Sua 106', 'Praia do Sua, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 107, 2000.00, 'Apartamento Mata da Praia 107', 'Mata da Praia, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 108, 1500.00, 'Apartamento Itarare 108', 'Itarare, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 109, 1750.00, 'Apartamento Santa Lucia 109', 'Santa Lucia, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 110, 1850.00, 'Apartamento Republica 110', 'Republica, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 111, 2200.00, 'Apartamento Centro Vila Velha 111', 'Centro, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 112, 2400.00, 'Apartamento Itapua 112', 'Itapua, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 113, 2100.00, 'Apartamento Praia da Costa 113', 'Praia da Costa, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 114, 1950.00, 'Apartamento Itaparica 114', 'Coqueiral de Itaparica, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('COMUM', 115, 1650.00, 'Apartamento Gloria 115', 'Gloria, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 116, 3200.00, 'Apartamento Camburi Luxo 116', 'Jardim Camburi, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 117, 3500.00, 'Apartamento Canto Luxo 117', 'Praia do Canto, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 118, 3800.00, 'Apartamento Mata da Praia Luxo 118', 'Mata da Praia, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 119, 3300.00, 'Apartamento Jardim da Penha Luxo 119', 'Jardim da Penha, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 120, 4000.00, 'Apartamento Praia da Costa Luxo 120', 'Praia da Costa, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 121, 3600.00, 'Apartamento Itapua Luxo 121', 'Itapua, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 122, 3400.00, 'Apartamento Enseada do Sua 122', 'Enseada do Sua, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 123, 3100.00, 'Apartamento Bento Ferreira Luxo 123', 'Bento Ferreira, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 124, 3900.00, 'Apartamento Itaparica Luxo 124', 'Coqueiral de Itaparica, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 125, 3700.00, 'Apartamento Barro Vermelho 125', 'Barro Vermelho, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 126, 4200.00, 'Apartamento Ilha do Boi 126', 'Ilha do Boi, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('LUXO', 127, 3500.00, 'Apartamento Santa Helena 127', 'Santa Helena, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 128, 5600.00, 'Apartamento Ilha do Boi Premium 128', 'Ilha do Boi, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 129, 5200.00, 'Apartamento Canto Premium 129', 'Praia do Canto, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 130, 6100.00, 'Apartamento Mata da Praia Premium 130', 'Mata da Praia, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 131, 5400.00, 'Apartamento Enseada do Sua Premium 131', 'Enseada do Sua, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 132, 5800.00, 'Apartamento Costa Premium 132', 'Praia da Costa, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 133, 5000.00, 'Apartamento Camburi Premium 133', 'Jardim Camburi, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 134, 6200.00, 'Apartamento Itapua Premium 134', 'Itapua, Vila Velha - ES', 'ALUGUEL', null, 'DISPONIVEL'),
    ('PREMIUM', 135, 5500.00, 'Apartamento Barro Vermelho Premium 135', 'Barro Vermelho, Vitoria - ES', 'ALUGUEL', null, 'DISPONIVEL');

