CREATE DATABASE news_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE categories(
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(25) NOT NULL UNIQUE
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE articles(
    article_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    category_id INT,
    published_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
   FOREIGN KEY (category_id) REFERENCES categories(category_id)
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO categories (category_name) VALUES 
('Politics'),
('Technology'),
('Health')
('Entertainment');


insert into articles (title, content,image_url,category_id) VALUES (
    'Starmer and Macron plead for patience in an impatient world',
     'content of article',
    'https://ichef.bbci.co.uk/news/1536/cpsprodpb/0374/live/2986c370-5def-11f0-969a-79dcb8968c75.jpg.webp',
    1
);

insert into articles (title, content,image_url,category_id) VALUES (
    'Migrant deal will be seen as failure if numbers don't fall',
     'content of article',
    'https://ichef.bbci.co.uk/news/1536/cpsprodpb/6aa0/live/36d26930-5d63-11f0-9040-f9c2d19390ca.jpg.webp',
    1
);

insert into articles (title, content,image_url,category_id) VALUES (
    'What happens inside the government\'s crisis room',
     '',
    'https://ichef.bbci.co.uk/news/1536/cpsprodpb/625e/live/86e62a90-5bfd-11f0-a40e-a1af2950b220.jpg.webp',
    1
);


insert into articles (title, content,image_url,category_id) VALUES (
    'Humiliation for Starmer as he loses control of Commons',
     '',
    'https://ichef.bbci.co.uk/news/1536/cpsprodpb/cd05/live/53bae0d0-56de-11f0-98e8-017ae6e9b2c4.jpg.webp',
    1
);

insert into articles (title, content,image_url,category_id) VALUES (
    'It''s too easy to claim benefits in UK, Badenoch says',
     '',
    'https://ichef.bbci.co.uk/news/1536/cpsprodpb/d8fb/live/9bda4b50-5d8a-11f0-a6b8-21ace6496903.jpg.webp',
    1
);

*************tech
insert into articles (title, content,image_url,category_id) VALUES (
    'Google adds image-to-video generation capability to Veo 3',
     '',
    'https://techcrunch.com/wp-content/uploads/2025/03/GettyImages-2169339854.jpg?resize=1280,914',
    2
);


insert into articles (title, content,image_url,category_id) VALUES (
    'AWS is launching an AI agent marketplace next week with Anthropic as a partne',
     '',
    'https://techcrunch.com/wp-content/uploads/2024/05/AWS-re-Invent-2021.jpeg?resize=1280,718',
    2
);

insert into articles (title, content,image_url,category_id) VALUES (
    'Nvidia reportedly plans to release new AI chip designed for China',
     '',
    'https://techcrunch.com/wp-content/uploads/2025/05/GettyImages-2216028442.jpg',
    2
);


insert into articles (title, content,image_url,category_id) VALUES (
    'Your iPad is your new computer',
     '',
    'https://techcrunch.com/wp-content/uploads/2024/05/CMC_7763.jpg?resize=1280,853',
    2
);
***********health
insert into articles(title,content,image_url,category_id) 
values ('Senegal joins growing list of countries that have eliminated trachoma',
'https://cdn.who.int/media/images/default-source/topics/diseases-and-conditions/trachoma/trachoma-post-surgery-checkup-senegal.tmb-549v.jpg?sfvrsn=a93513fd_2',3);

insert into articles(title,content,image_url,category_id) 
values ('Joint statement by OCHA, UNDP, UNFPA, UNOPS, UNRWA, WFP and WHO on fuel shortage in Gaza',
       'content of article',
       'https://cdn.who.int/media/images/default-source/emergencies-and-disasters/2023---conflict-in-israel-and-the-occupied-palestinian-territory/arrival-of-aid-in-gaza.tmb-1024v.jpg?sfvrsn=ed10dab0_4',3);





