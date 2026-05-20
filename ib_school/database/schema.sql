CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL
);

CREATE TABLE settings (
    key TEXT PRIMARY KEY,
    value TEXT
);

CREATE TABLE hero_slides (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    subtitle TEXT,
    image_url TEXT,
    display_order INTEGER DEFAULT 0
);

CREATE TABLE features (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    icon TEXT,
    color TEXT,
    description TEXT,
    display_order INTEGER DEFAULT 0
);

CREATE TABLE founder_vision (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    text TEXT,
    author TEXT,
    author_role TEXT
);

CREATE TABLE pillars (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    number INTEGER,
    title TEXT,
    subtitle TEXT,
    description TEXT,
    color TEXT,
    display_order INTEGER DEFAULT 0
);

CREATE TABLE articles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_day TEXT,
    date_month TEXT,
    category TEXT,
    title TEXT,
    description TEXT,
    author TEXT,
    views INTEGER DEFAULT 0,
    image_url TEXT,
    display_order INTEGER DEFAULT 0
);

CREATE TABLE testimonials (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    author TEXT,
    avatar_url TEXT,
    text TEXT,
    stars INTEGER DEFAULT 5,
    display_order INTEGER DEFAULT 0
);

CREATE TABLE cta (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    subtitle TEXT,
    note TEXT
);

-- Seed data
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password is 'password'

INSERT INTO settings (key, value) VALUES ('site_title', 'IB School - The Best Character School in Medan');
INSERT INTO settings (key, value) VALUES ('site_description', 'IB School is a national plus school focused on character development to nurture students into individuals with integrity and a global mindset through 10 core values.');
INSERT INTO settings (key, value) VALUES ('site_keywords', 'Sekolah terbaik di medan, IB School, Integritas Bangsa, Sekolah IB, Character school, Sekolah National Plus, TK di medan, SD di Medan, SMP di Medan');
INSERT INTO settings (key, value) VALUES ('phone', '085360121943');
INSERT INTO settings (key, value) VALUES ('email', 'integritasbangsa@gmail.com');
INSERT INTO settings (key, value) VALUES ('address', 'Jl. Gatot Subroto No. 16, Cinta Damai, Medan');
INSERT INTO settings (key, value) VALUES ('facebook', 'https://www.facebook.com/IntegritasBangsa/');
INSERT INTO settings (key, value) VALUES ('instagram', 'https://www.instagram.com/integritasbangsa/');
INSERT INTO settings (key, value) VALUES ('tiktok', 'https://www.tiktok.com/@integritasbangsa');
INSERT INTO settings (key, value) VALUES ('youtube', 'https://www.youtube.com/@IntegritasBangsa');

INSERT INTO hero_slides (title, subtitle, image_url, display_order) VALUES ('True Education, <br> <span class="highlight">Builds Character</span>', '<strong>Our Vision:</strong> To be a person of good character with many achievements', 'assets/img/tkasal.png', 1);
INSERT INTO hero_slides (title, subtitle, image_url, display_order) VALUES ('Build minds now, <span class="highlight">Big Impact Tomorrow</span>', '<strong>Our Mission:</strong> To ensure the highest quality education for our students', 'assets/img/sdawal.png', 2);
INSERT INTO hero_slides (title, subtitle, image_url, display_order) VALUES ('From Knowledge, <span class="highlight">To Leadership</span>', '<strong>Inspiring students:</strong> With knowledge to become smart future leaders.', 'assets/img/ibsmp.png', 3);

INSERT INTO features (title, icon, color, description, display_order) VALUES ('Character Building', 'assets/img/icon/about_1_1.svg', '#FF7F00', 'Through our core values, we inspire integrity to every student, shaping future leaders to be smart and ethical.', 1);
INSERT INTO features (title, icon, color, description, display_order) VALUES ('National Plus School', 'assets/img/icon/about_1_2.svg', '#FE5A86', 'We combine global perspectives with the National Plus curriculum to prepare students for a global future.', 2);
INSERT INTO features (title, icon, color, description, display_order) VALUES ('S.T.E.A.M', 'assets/img/icon/about_1_3.svg', '#ffcc00', 'We implement S.T.E.A.M (Science, Technology, Engineering, Arts & Mathematics) to inspire creativity, critical thinking, and problem-solving skills.', 3);
INSERT INTO features (title, icon, color, description, display_order) VALUES ('Our Approach & Culture', 'assets/img/icon/about_1_4.svg', '#B560F3', 'We prioritize students and parents as valued partners, providing them the best services. Our culture is we do what we say.', 4);

INSERT INTO founder_vision (text, author, author_role) VALUES ('"Computer Science is not just about coding or advanced AI. It is a canvas to train our children''s <span style=\"color: #FF5E00; font-weight: 600;\">integrity, logic, and creativity</span>. At IB School, technology and character must go hand in hand. With AI, students not only become skilled at using tools but also <span style=\"color: #023b68; font-weight: 600;\">wise in creating solutions for good</span>."', 'Mr. Andreas Marpaung, Ph.D', '');

INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (1, 'ACCOUNTABILITY', '(RESPECT*, COURTESY*)', 'Accountability refers to the responsibility that teachers, students, school leaders, and even parents have to ensure learning and development happen effectively and ethically.', '#00FF00', 1);
INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (2, 'CONSISTENCY', '(PERSEVERANCE*)', 'Consistency means keeping rules, expectation, routines, and teaching approaches steady and predictable so that children feel safe, supported, and ready to learn.', '#1E22D9', 2);
INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (3, 'HONESTY', '(HONESTY*)', 'Honesty means telling the truth, owning up to actions, and being sincere with others - whether it''s with teachers, classmates, or oneself.', '#F28C5B', 3);
INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (4, 'ENDURANCE', '(SPORTSMANSHIP*)', 'Endurance means not giving up, even when something is hard or takes time. It''s about sticking with a task, challenge, or learning goal until it''s done - even if it feels frustrating.', '#A77FFF', 4);
INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (5, 'TRUSTWORTHINESS', '(CONFIDENCE*)', 'Trustworthiness means being someone others can count on to be honest, responsible, and do the right thing - even when no one is watching.', '#F9C700', 5);
INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (6, 'PEACEMAKING', '(GOD FEARING*)', 'Peacemaking means helping to solve conflicts calmly and kindly, and working to keep the classroom a safe, friendly place where everyone feels respected.', '#FF4F73', 6);
INSERT INTO pillars (number, title, subtitle, description, color, display_order) VALUES (7, 'PRIORITY', '(RESPONSIBILITY*, JUDGMENT*)', 'Priority means knowing what is most important and focusing on that first - whether it''s tasks, behavior, or learning goals.', '#6B0A00', 7);

INSERT INTO articles (date_day, date_month, category, title, description, author, views, image_url, display_order) VALUES ('15', 'Mar', 'Pendidikan', 'Membangun Karakter Anak Sejak Dini', 'Pendidikan karakter menjadi fondasi penting membentuk generasi berintegritas dan berakhlak mulia.', 'Admin', 128, 'assets/img/tkasal.png', 1);
INSERT INTO articles (date_day, date_month, category, title, description, author, views, image_url, display_order) VALUES ('22', 'Mar', 'Academics', 'Metode Pembelajaran STEAM di IB School', 'Mengintegrasikan sains, teknologi, teknik, seni, dan matematika untuk mengembangkan kreativitas siswa.', 'Guru', 95, 'assets/img/sdawal.png', 2);
INSERT INTO articles (date_day, date_month, category, title, description, author, views, image_url, display_order) VALUES ('05', 'Apr', 'Ekstrakurikuler', 'Prestasi Siswa di Kompetisi Internal', 'Siswa IB School menunjukkan bakat terbaik mereka dalam ajang kompetisi yang digelar meriah.', 'Coach', 210, 'assets/img/ibsmp.png', 3);

INSERT INTO testimonials (author, avatar_url, text, stars, display_order) VALUES ('Keyleen''s Father', 'assets/img/keyleen.png', 'I chose IB School for my child from Preschool until now because the teachers really care and are professional. They also help my child become more confident and creative.', 5, 1);
INSERT INTO testimonials (author, avatar_url, text, stars, display_order) VALUES ('Naehan''s Mom', 'assets/img/naehan.png', 'IB School is a good and comfortable place for my child to learn. The school yard is big, the environment is clean, and the teachers really care. I''m very proud that my child goes to IB School.', 5, 2);
INSERT INTO testimonials (author, avatar_url, text, stars, display_order) VALUES ('Detail''s Parents', 'assets/img/detail.png', 'Why did I choose IB School from so many schools in Medan? Because the teaching and education quality here is very good, and the learning atmosphere is fun, so it''s easier for children to understand the lessons.', 5, 3);

INSERT INTO cta (title, subtitle, note) VALUES ('JOIN OUR <span class="cta-highlight">HAPPY</span> LEARNERS!', 'Preschool, Elementary & Middle School', '*Special early bird discount available');
