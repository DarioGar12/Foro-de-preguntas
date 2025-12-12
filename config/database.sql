-- crear la base de datos (si no existe) y usarla
create database if not exists foro_qa;
use foro_qa;

-- tabla Users
create table if not exists Users (
  id int auto_increment primary key,
  username varchar(100) not null unique,
  email varchar(255) not null unique,
  password varchar(255) not null,
  created_at timestamp not null default current_timestamp,
  updated_at timestamp not null default current_timestamp on update current_timestamp
);

-- tabla Questions
create table if not exists Questions (
  id int auto_increment primary key,
  user_id int default null,
  title varchar(255) not null,
  content text not null,
  created_at timestamp not null default current_timestamp,
  updated_at timestamp not null default current_timestamp on update current_timestamp,
  foreign key (user_id) references Users(id) on delete set null
);

-- tabla Answers
create table if not exists Answers (
  id int auto_increment primary key,
  question_id int not null,
  user_id int default null,
  content text not null,
  created_at timestamp not null default current_timestamp,
  updated_at timestamp not null default current_timestamp on update current_timestamp,
  votes_count int not null default 0,
  foreign key (question_id) references Questions(id) on delete cascade,
  foreign key (user_id) references Users(id) on delete set null,
  index idx_answers_question_id (question_id),
  index idx_answers_user_id (user_id)
);

-- tabla Votes

create table if not exists Votes (
  id int auto_increment primary key,
  answer_id int not null,
  user_id int default null,
  session_id varchar(128) default null,
  value tinyint not null check (value in (1, -1)),
  created_at timestamp not null default current_timestamp,
  foreign key (answer_id) references Answers(id) on delete cascade,
  foreign key (user_id) references Users(id) on delete set null,
  index idx_votes_answer_id (answer_id),
  index idx_votes_user_id (user_id),
  index idx_votes_session_id (session_id)
);

-- datos de ejemplo (Questions)
insert into Questions (title, content) values
('¿qué es php?', 'Se lo es php pero solo tengo la definicion simple'),
('¿cómo funciona un foro simple?', 'Se la estructura de un foro pero no se como es su codigo');
