create table cat
(
    id      integer not null
        constraint cat_pk
            primary key autoincrement,
    subject text not null,
    content text not null
);
