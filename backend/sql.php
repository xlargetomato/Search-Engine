<?php

// Include database connection settings
include("settings.php");
error_reporting(1);
// Connect to MySQL server
$MM = mysqli_connect($host, $user, $pass);
$admin_password = '$2y$10$t7lVVqxMm0TdiFArVRBeJOUW8KkZ5dHt/hEMFeIPy1oUMvqihsvTi';
// Check connection
if (!$MM) {
    die('Could not connect: ' . mysqli_error($MM));
}



// Check if database selection succeeded
    // Create the database
    
    $create_db_sql = "CREATE DATABASE IF NOT EXISTS " . $db;
    if (mysqli_query($MM, $create_db_sql)) {
        if(!mysqli_select_db($MM,$db)){
        echo "Database " . $db . " created successfully" . "<br/>";
        
        // Reconnect to the MySQL server after creating the database
        mysqli_close($MM);
        $MM = mysqli_connect($host, $user, $pass, $db);
        if (!$MM) {
            die('Could not connect: ' . mysqli_error($MM));
        }
    }
    } else {
        echo 'Error creating database: ' . mysqli_error($MM) . "<br/>";
        die(); // Stop execution if unable to create database
    }


// Check if the 'dict' table exists
$query = "SHOW TABLES LIKE 'dict'";
$result = mysqli_query($MM, $query);

// Check if the query executed successfully
if (!$result) {
    die('Error checking for table: ' . mysqli_error($MM));
}

// Check if 'dict' table doesn't exist, create it
if (mysqli_num_rows($result) == 0) {
    $create_table_sql = "
    CREATE TABLE `dict` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `search_query_ar` VARCHAR(255),
        `search_query_en` VARCHAR(255),
        `file_url` VARCHAR(255),
        `content_type` ENUM('image', 'video', 'doc', 'article'),
        `description` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    
    CREATE TABLE `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL,
        `password` CHAR(60),
        `role` ENUM('user', 'admin') DEFAULT 'user',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE `user_favorites` (
        `user_id` INT,
        `post_id` INT,
        `favorited_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`user_id`, `post_id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
        FOREIGN KEY (`post_id`) REFERENCES `dict`(`id`)
    );

    CREATE TABLE `comments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT,
        `post_id` INT,
        `comment_text` TEXT,
        `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
        FOREIGN KEY (`post_id`) REFERENCES `dict`(`id`)
    );
    INSERT INTO `dict` (`search_query_ar`, `description`) VALUES
        ('الذكاء الاصطناعي', 'الذكاء الاصطناعي يشير إلى تطوير الأنظمة التي يمكنها أداء مهام تتطلب عادة الذكاء البشري.'),
        ('تعلم الآلة', 'تعلم الآلة هو جزء من الذكاء الاصطناعي يستخدم الخوارزميات لتحليل البيانات والتعلم منها.'),
        ('البيانات الضخمة', 'البيانات الضخمة هي مجموعة بيانات ضخمة ومعقدة تتطلب أدوات وتقنيات متقدمة للتحليل.'),
        ('الواقع الافتراضي', 'الواقع الافتراضي هو تقنية تتيح للمستخدمين تجربة بيئة ثلاثية الأبعاد باستخدام أجهزة مثل نظارات الواقع الافتراضي.'),
        ('الواقع المعزز', 'الواقع المعزز يضيف عناصر افتراضية إلى العالم الحقيقي من خلال استخدام كاميرات أو أجهزة أخرى.'),
        ('إنترنت الأشياء', 'إنترنت الأشياء هو مفهوم يشير إلى توصيل الأجهزة بشبكة الإنترنت لتبادل المعلومات والبيانات.'),
        ('الأمن السيبراني', 'الأمن السيبراني يهتم بحماية الشبكات والأنظمة من الهجمات السيبرانية والاختراقات.'),
        ('الحوسبة السحابية', 'الحوسبة السحابية هي استخدام موارد الحوسبة عبر الإنترنت بدلاً من الأجهزة المادية المحلية.'),
        ('سلسلة الكتل', 'سلسلة الكتل هي تقنية سجل موزع تسجل المعاملات بطريقة آمنة وشفافة.'),
        ('الذكاء الاصطناعي التوليدي', 'الذكاء الاصطناعي التوليدي هو نوع من الذكاء الاصطناعي الذي يمكنه توليد محتوى جديد بناءً على الأنماط الموجودة.'),
        ('الحوسبة الكمومية', 'الحوسبة الكمومية تعتمد على مبادئ ميكانيكا الكم لتقديم أداء عالٍ ومعالجة بيانات معقدة.'),
        ('الذكاء الاصطناعي للروبوتات', 'الذكاء الاصطناعي للروبوتات يركز على استخدام الذكاء الاصطناعي لتحسين أداء الروبوتات.'),
        ('تعلم الآلة العميق', 'تعلم الآلة العميق يستخدم الشبكات العصبية متعددة الطبقات لتحليل البيانات المعقدة.'),
        ('الشبكات العصبية', 'الشبكات العصبية هي نماذج حاسوبية مستوحاة من طريقة عمل الدماغ البشري.'),
        ('التعلم المعزز', 'التعلم المعزز هو نهج في تعلم الآلة حيث يتعلم النموذج من خلال التفاعل مع البيئة والحصول على مكافآت.'),
        ('الحوسبة المتنقلة', 'الحوسبة المتنقلة هي استخدام الأجهزة المحمولة للوصول إلى موارد الحوسبة والاتصال بشبكة الإنترنت.'),
        ('الذكاء الاصطناعي التنبؤي', 'الذكاء الاصطناعي التنبؤي يستخدم البيانات التاريخية للتنبؤ بالأحداث المستقبلية.'),
        ('التحليلات البيانية', 'التحليلات البيانية هي طريقة لتحليل البيانات باستخدام الرسوم البيانية والاتصالات بين العقد.'),
        ('الروبوتات الطبية', 'الروبوتات الطبية هي استخدام الروبوتات في تطبيقات الرعاية الصحية والجراحات.'),
        ('الذكاء الاصطناعي للطب الحيوي', 'الذكاء الاصطناعي للطب الحيوي يستخدم الذكاء الاصطناعي لتحسين التطبيقات الطبية.'),
        ('الحوسبة الحافة', 'الحوسبة الحافة تشير إلى معالجة البيانات عند الحافة، أي قرب مصادر البيانات بدلاً من السحابة.'),
        ('الواقع المختلط', 'الواقع المختلط هو مزيج من الواقع الافتراضي والمعزز حيث تتفاعل العناصر الافتراضية مع العالم الحقيقي.'),
        ('الروبوتات الصناعية', 'الروبوتات الصناعية هي استخدام الروبوتات في التصنيع والعمليات الصناعية.'),
        ('الحوسبة الشبكية', 'الحوسبة الشبكية هي نموذج يستخدم موارد الحوسبة الموزعة عبر شبكة لتحقيق أداء عالٍ.'),
        ('الحوسبة المتوازية', 'الحوسبة المتوازية تشير إلى تنفيذ مهام متعددة في وقت واحد باستخدام العديد من المعالجات.'),
        ('الشبكات العصبية التلافيفية', 'الشبكات العصبية التلافيفية هي نوع من الشبكات العصبية يستخدم للمعالجة البصرية.'),
        ('الحوسبة المركزية', 'الحوسبة المركزية تعتمد على وجود مركزية في الموارد والتحكم.'),
        ('الحوسبة اللامركزية', 'الحوسبة اللامركزية تشير إلى توزيع الموارد والتحكم عبر شبكة.'),
        ('النظم الخبيرة', 'النظم الخبيرة هي أنظمة تعتمد على قواعد ومعرفة متخصصين لتقديم استشارات.'),
        ('الخوارزميات الجينية', 'الخوارزميات الجينية هي خوارزميات تعتمد على مبادئ الوراثة والتطور لحل المشكلات المعقدة.'),
        ('التعلم التنافسي', 'التعلم التنافسي هو نهج في تعلم الآلة حيث تتنافس العقد لتحقيق أفضل النتائج.'),
        ('الأتمتة', 'الأتمتة هي استخدام التكنولوجيا لتنفيذ مهام تلقائياً بدون تدخل بشري.'),
        ('الحوسبة فائقة الأداء', 'الحوسبة فائقة الأداء تشير إلى استخدام موارد حوسبة قوية لتحقيق أداء عالٍ.'),
        ('الحوسبة الموحدة', 'الحوسبة الموحدة هي نموذج يدمج موارد الحوسبة والشبكات والتخزين في نظام واحد.'),
        ('الذكاء الاصطناعي الأخلاقي', 'الذكاء الاصطناعي الأخلاقي يهتم بالجوانب الأخلاقية المتعلقة بتطوير واستخدام الذكاء الاصطناعي.'),
        ('الذكاء الاصطناعي للمحادثة', 'الذكاء الاصطناعي للمحادثة هو مجال يهتم بتطوير الأنظمة التي يمكنها التفاعل مع البشر بشكل طبيعي.'),
        ('الذكاء الاصطناعي للتعرف على الصوت', 'الذكاء الاصطناعي للتعرف على الصوت يركز على تطوير أنظمة يمكنها التعرف على الصوت البشري.'),
        ('الذكاء الاصطناعي للرؤية الحاسوبية', 'الذكاء الاصطناعي للرؤية الحاسوبية يهتم بتحليل الصور والفيديو باستخدام الذكاء الاصطناعي.'),
        ('الروبوتات الحيوية', 'الروبوتات الحيوية هي مجال يتعامل مع الروبوتات التي تحاكي أو تتفاعل مع الكائنات الحية.'),
        ('الحوسبة الحيوية', 'الحوسبة الحيوية هي مجال يدمج الحوسبة مع التطبيقات البيولوجية.'),
        ('تحليلات البيانات الحيوية', 'تحليلات البيانات الحيوية تتعامل مع تحليل البيانات البيولوجية باستخدام أدوات حوسبة.'),
        ('الروبوتات البرمجية', 'الروبوتات البرمجية هي مجال يستخدم البرمجيات لإنشاء روبوتات تقوم بمهام مبرمجة.'),
        ('الذكاء الاصطناعي للتحليل الرياضي', 'الذكاء الاصطناعي للتحليل الرياضي يركز على استخدام الذكاء الاصطناعي لتحليل الأنماط الرياضية.'),
        ('الذكاء الاصطناعي لتحليل اللغة', 'الذكاء الاصطناعي لتحليل اللغة يهتم بتحليل النصوص واللغة باستخدام الذكاء الاصطناعي.'),
        ('تحليل النصوص', 'تحليل النصوص هو مجال يتعامل مع تحليل النصوص لفهم الأنماط والمعاني.'),
        ('تحليل المشاعر', 'تحليل المشاعر هو تقنية تستخدم لتحليل العواطف والمشاعر من النصوص.'),
        ('الروبوتات الذكية', 'الروبوتات الذكية تعتمد على الذكاء الاصطناعي لتحسين أداء الروبوتات.'),
        ('الروبوتات المستقلة', 'الروبوتات المستقلة هي روبوتات يمكنها العمل بشكل مستقل دون تدخل بشري.'),
        ('الروبوتات التعاونية', 'الروبوتات التعاونية هي روبوتات يمكنها العمل بالتعاون مع البشر.'),
        ('الروبوتات الاجتماعية', 'الروبوتات الاجتماعية هي روبوتات مصممة للتفاعل الاجتماعي مع البشر.'),
        ('الروبوتات التفاعلية', 'الروبوتات التفاعلية هي روبوتات مصممة للتفاعل مع البشر والبيئة المحيطة.'),
        ('الروبوتات الذكية الصناعية', 'الروبوتات الذكية الصناعية تعتمد على الذكاء الاصطناعي لتحسين أداء الروبوتات في البيئات الصناعية.'),
        ('أنظمة اتخاذ القرار الذكية', 'أنظمة اتخاذ القرار الذكية تعتمد على الذكاء الاصطناعي لمساعدة الأشخاص على اتخاذ قرارات أفضل.'),
        ('الذكاء الاصطناعي لتقنيات التعرف على الوجوه', 'الذكاء الاصطناعي لتقنيات التعرف على الوجوه يركز على تطوير أنظمة يمكنها التعرف على الوجوه البشرية.'),
        ('الروبوتات للمساعدة في التعليم', 'الروبوتات للمساعدة في التعليم هي استخدام الروبوتات لتحسين تجربة التعليم.'),
        ('أنظمة اتخاذ القرار التنبؤية', 'أنظمة اتخاذ القرار التنبؤية تعتمد على الذكاء الاصطناعي للتنبؤ بالنتائج المحتملة.'),
        ('أنظمة اتخاذ القرار المعتمدة على البيانات', 'أنظمة اتخاذ القرار المعتمدة على البيانات تستخدم البيانات لتوجيه عملية اتخاذ القرار.'),
        ('الذكاء الاصطناعي لفهم الصور', 'الذكاء الاصطناعي لفهم الصور يهتم بتحليل وفهم الصور باستخدام الذكاء الاصطناعي.'),
        ('الروبوتات الذكية التفاعلية', 'الروبوتات الذكية التفاعلية تعتمد على الذكاء الاصطناعي لتقديم تفاعل أفضل مع البشر.'),
        ('الروبوتات للتطبيقات الزراعية', 'الروبوتات للتطبيقات الزراعية هي استخدام الروبوتات لتحسين العمليات الزراعية.'),
        ('الروبوتات للتطبيقات الصناعية', 'الروبوتات للتطبيقات الصناعية هي استخدام الروبوتات لتحسين الإنتاج الصناعي.'),
        ('الروبوتات للمساعدة في الرعاية الصحية', 'الروبوتات للمساعدة في الرعاية الصحية هي استخدام الروبوتات لتحسين الرعاية الصحية.'),
        ('أنظمة اتخاذ القرار الموزعة', 'أنظمة اتخاذ القرار الموزعة تعتمد على توزيع اتخاذ القرار عبر شبكات متعددة.'),
        ('الحوسبة الموحدة', 'الحوسبة الموحدة هي دمج موارد الحوسبة والشبكات في نظام واحد.'),
        ('أنظمة اتخاذ القرار اللامركزية', 'أنظمة اتخاذ القرار اللامركزية تعتمد على توزيع اتخاذ القرار بين أطراف متعددة.'),
        ('الروبوتات الذكية الموزعة', 'الروبوتات الذكية الموزعة تعتمد على توزيع الذكاء الاصطناعي عبر روبوتات متعددة.'),
        ('الروبوتات التعاونية الموزعة', 'الروبوتات التعاونية الموزعة تعتمد على تعاون روبوتات متعددة لتحقيق الأهداف.'),
        ('الذكاء الاصطناعي لفهم النصوص', 'الذكاء الاصطناعي لفهم النصوص يركز على تحليل النصوص وفهمها باستخدام الذكاء الاصطناعي.'),
        ('أنظمة اتخاذ القرار المعتمدة على الذكاء الاصطناعي', 'أنظمة اتخاذ القرار المعتمدة على الذكاء الاصطناعي تعتمد على الذكاء الاصطناعي لاتخاذ قرارات معقدة.'),
        ('الروبوتات الذكية الصناعية', 'الروبوتات الذكية الصناعية تعتمد على الذكاء الاصطناعي لتحسين أداء الروبوتات في البيئة الصناعية.');
    INSERT INTO `dict` (`search_query_en`, `description`) VALUES
    ('Artificial Intelligence', 'Artificial Intelligence refers to the development of systems capable of performing tasks that typically require human intelligence.'),
    ('Machine Learning', 'Machine Learning is a part of Artificial Intelligence that uses algorithms to analyze and learn from data.'),
    ('Big Data', 'Big Data is a large and complex set of data that requires advanced tools and techniques for analysis.'),
    ('Virtual Reality', 'Virtual Reality is a technology that allows users to experience a 3D environment using devices like VR headsets.'),
    ('Augmented Reality', 'Augmented Reality adds virtual elements to the real world using cameras or other devices.'),
    ('Internet of Things', 'Internet of Things is a concept that refers to connecting devices to the internet for exchanging information and data.'),
    ('Cybersecurity', 'Cybersecurity focuses on protecting networks and systems from cyber-attacks and breaches.'),
    ('Cloud Computing', 'Cloud Computing is the use of computing resources over the internet instead of local physical devices.'),
    ('Blockchain', 'Blockchain is a distributed ledger technology that records transactions in a secure and transparent manner.'),
    ('Generative Artificial Intelligence', 'Generative Artificial Intelligence is a type of AI that can generate new content based on existing patterns.'),
    ('Quantum Computing', 'Quantum Computing is based on the principles of quantum mechanics to deliver high performance and complex data processing.'),
    ('Artificial Intelligence for Robotics', 'Artificial Intelligence for Robotics focuses on using AI to improve the performance of robots.'),
    ('Deep Machine Learning', 'Deep Machine Learning uses multi-layered neural networks to analyze complex data.'),
    ('Neural Networks', 'Neural Networks are computational models inspired by how the human brain works.'),
    ('Reinforcement Learning', 'Reinforcement Learning is an approach in Machine Learning where a model learns by interacting with the environment and receiving rewards.'),
    ('Mobile Computing', 'Mobile Computing is the use of mobile devices to access computing resources and connect to the internet.'),
    ('Predictive Artificial Intelligence', 'Predictive Artificial Intelligence uses historical data to predict future events.'),
    ('Graph Analytics', 'Graph Analytics is a way to analyze data using graphs and connections between nodes.'),
    ('Medical Robotics', 'Medical Robotics involves the use of robots in healthcare applications and surgeries.'),
    ('Artificial Intelligence for Biomedical', 'Artificial Intelligence for Biomedical uses AI to improve medical applications.'),
    ('Edge Computing', 'Edge Computing refers to processing data at the edge, near data sources, instead of in the cloud.'),
    ('Mixed Reality', 'Mixed Reality is a mix of Virtual Reality and Augmented Reality where virtual elements interact with the real world.'),
    ('Industrial Robotics', 'Industrial Robotics involves the use of robots in manufacturing and industrial processes.'),
    ('Grid Computing', 'Grid Computing is a model that uses distributed computing resources across a network to achieve high performance.'),
    ('Parallel Computing', 'Parallel Computing refers to executing multiple tasks at once using multiple processors.'),
    ('Convolutional Neural Networks', 'Convolutional Neural Networks are a type of neural network used for visual processing.'),
    ('Centralized Computing', 'Centralized Computing relies on centralized resources and control.'),
    ('Decentralized Computing', 'Decentralized Computing refers to distributing resources and control across a network.'),
    ('Expert Systems', 'Expert Systems are systems that rely on rules and expert knowledge to provide advice.'),
    ('Genetic Algorithms', 'Genetic Algorithms are algorithms based on principles of genetics and evolution to solve complex problems.'),
    ('Competitive Learning', 'Competitive Learning is an approach in Machine Learning where nodes compete to achieve the best outcomes.'),
    ('Automation', 'Automation is the use of technology to execute tasks automatically without human intervention.'),
    ('High-Performance Computing', 'High-Performance Computing refers to the use of powerful computing resources to achieve high performance.'),
    ('Unified Computing', 'Unified Computing is a model that integrates computing, networking, and storage resources into a single system.'),
    ('Ethical Artificial Intelligence', 'Ethical Artificial Intelligence focuses on the ethical aspects of developing and using Artificial Intelligence.'),
    ('Conversational Artificial Intelligence', 'Conversational Artificial Intelligence is a field focusing on developing systems that can interact with humans naturally.'),
    ('Artificial Intelligence for Voice Recognition', 'Artificial Intelligence for Voice Recognition focuses on developing systems that can recognize human voice.'),
    ('Artificial Intelligence for Computer Vision', 'Artificial Intelligence for Computer Vision focuses on analyzing images and videos using Artificial Intelligence.'),
    ('Bio-robotics', 'Bio-robotics is a field that deals with robots that mimic or interact with living organisms.'),
    ('Bio-computing', 'Bio-computing is a field that integrates computing with biological applications.'),
    ('Bioinformatics Data Analytics', 'Bioinformatics Data Analytics deals with analyzing biological data using computational tools.'),
    ('Software Robotics', 'Software Robotics is a field that uses software to create robots that perform programmed tasks.'),
    ('Artificial Intelligence for Mathematical Analytics', 'Artificial Intelligence for Mathematical Analytics focuses on using AI to analyze mathematical patterns.'),
    ('Artificial Intelligence for Language Analysis', 'Artificial Intelligence for Language Analysis focuses on analyzing texts and language using Artificial Intelligence.'),
    ('Text Analytics', 'Text Analytics is a field that deals with analyzing texts to understand patterns and meanings.'),
    ('Sentiment Analysis', 'Sentiment Analysis is a technique used to analyze emotions and sentiments from texts.'),
    ('Smart Robotics', 'Smart Robotics relies on Artificial Intelligence to improve robot performance.'),
    ('Autonomous Robotics', 'Autonomous Robotics are robots that can operate independently without human intervention.'),
    ('Collaborative Robotics', 'Collaborative Robotics are robots that can work collaboratively with humans.'),
    ('Social Robotics', 'Social Robotics are robots designed for social interaction with humans.'),
    ('Interactive Robotics', 'Interactive Robotics are robots designed to interact with humans and the surrounding environment.'),
    ('Industrial Smart Robotics', 'Industrial Smart Robotics relies on Artificial Intelligence to improve robot performance in industrial environments.'),
    ('Intelligent Decision Systems', 'Intelligent Decision Systems rely on Artificial Intelligence to help people make better decisions.'),
    ('Artificial Intelligence for Face Recognition', 'Artificial Intelligence for Face Recognition focuses on developing systems that can recognize human faces.'),
    ('Robotics for Educational Assistance', 'Robotics for Educational Assistance involves using robots to improve the educational experience.'),
    ('Predictive Decision Systems', 'Predictive Decision Systems rely on Artificial Intelligence to predict potential outcomes.'),
    ('Data-Driven Decision Systems', 'Data-Driven Decision Systems use data to guide decision-making.'),
    ('Artificial Intelligence for Image Understanding', 'Artificial Intelligence for Image Understanding focuses on analyzing and understanding images using Artificial Intelligence.'),
    ('Interactive Smart Robotics', 'Interactive Smart Robotics relies on Artificial Intelligence to provide better interaction with humans.'),
    ('Robotics for Agricultural Applications', 'Robotics for Agricultural Applications involves using robots to improve agricultural processes.'),
    ('Robotics for Industrial Applications', 'Robotics for Industrial Applications involves using robots to improve industrial production.'),
    ('Robotics for Healthcare Assistance', 'Robotics for Healthcare Assistance involves using robots to improve healthcare.'),
    ('Distributed Decision Systems', 'Distributed Decision Systems rely on distributing decision-making across multiple networks.'),
    ('Unified Computing', 'Unified Computing involves integrating computing and networking resources into one system.'),
    ('Decentralized Decision Systems', 'Decentralized Decision Systems rely on distributing decision-making among multiple parties.'),
    ('Distributed Smart Robotics', 'Distributed Smart Robotics relies on distributing Artificial Intelligence across multiple robots.'),
    ('Distributed Collaborative Robotics', 'Distributed Collaborative Robotics relies on the collaboration of multiple robots to achieve goals.'),
    ('Artificial Intelligence for Text Understanding', 'Artificial Intelligence for Text Understanding focuses on analyzing and understanding texts using Artificial Intelligence.'),
    ('Artificial Intelligence-Based Decision Systems', 'Artificial Intelligence-Based Decision Systems rely on Artificial Intelligence to make complex decisions.'),
    ('Industrial Smart Robotics', 'Industrial Smart Robotics relies on Artificial Intelligence to improve robot performance in industrial environments.');
    INSERT INTO `users`(`username`, `password`, `role`) VALUES ('admin','$admin_password','admin');";
    if (mysqli_multi_query($MM, $create_table_sql)) {
        echo "Tables created successfully" . "<br/>";
        
    } else {
        echo 'Error creating table: ' . mysqli_error($MM) . "<br/>";
        die(); // Stop execution if unable to create table
    }
}
?>
