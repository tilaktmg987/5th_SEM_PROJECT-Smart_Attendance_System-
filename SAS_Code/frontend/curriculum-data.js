/**
 * AttendX — Department & semester-wise subject catalog.
 * Program slugs must match teacher_panel programToSlug() output.
 */
window.AttendXCurriculum = {
    subjectsByProgram: {},

    subjectsByProgramAndSemester: {
        /* ========== Science & Technology (TU-style 8 semesters) ========== */
        bsc_computer_science: {
            "1": ["English I", "Mathematics I", "Computer Fundamentals and Applications", "Digital Logic", "Society and Technology"],
            "2": ["English II", "Mathematics II", "C Programming", "Microprocessor and Computer Architecture", "Financial Accounting"],
            "3": ["Data Structures and Algorithms", "Object Oriented Programming in Java", "Probability and Statistics", "Database Management System", "System Analysis and Design"],
            "4": ["Operating System", "Computer Networks", "Software Engineering", "Web Technology", "Numerical Methods"],
            "5": ["Computer Graphics", "Network Programming", "Theory of Computation", "Artificial Intelligence", "Technical Writing"],
            "6": ["Compiler Design", "Mobile Application Development", "Information Security", "Distributed System", "Project Work I"],
            "7": ["Advanced Database", "Machine Learning", "Elective I (College-specific)", "Project Work II", "Internship"],
            "8": ["Research Methodology", "Elective II (College-specific)", "Elective III (College-specific)", "Final Project / Thesis"]
        },
        bsc_information_technology: {
            "1": ["English I", "Mathematics I", "Computer Fundamentals and Applications", "Digital Logic", "Introduction to Information Technology"],
            "2": ["English II", "Mathematics II", "C Programming", "Microprocessor and Computer Architecture", "Financial Accounting"],
            "3": ["Data Structures and Algorithms", "Object Oriented Programming in Java", "Probability and Statistics", "Database Management System", "System Analysis and Design"],
            "4": ["Operating System", "Computer Networks", "Software Engineering", "Web Technology", "Numerical Methods"],
            "5": ["IT Infrastructure Management", "Network Programming", "E-Governance", "Artificial Intelligence", "Technical Writing"],
            "6": ["Mobile Application Development", "Information Security", "Cloud Computing", "Distributed System", "Project Work I"],
            "7": ["Advanced Database", "Machine Learning", "Elective I (College-specific)", "Project Work II", "Internship"],
            "8": ["Research Methodology", "Elective II (College-specific)", "Elective III (College-specific)", "Final Project / Thesis"]
        },
        bachelor_in_information_technology_bit: {
            "1": ["English I", "Nepali I", "Mathematics I", "Computer Fundamentals and Applications", "Digital Logic", "Society and Technology"],
            "2": ["English II", "Nepali II", "Mathematics II", "C Programming", "Microprocessor and Computer Architecture", "Financial Accounting"],
            "3": ["Data Structures and Algorithms", "Object Oriented Programming in Java", "Probability and Statistics", "Database Management System", "System Analysis and Design", "Economics"],
            "4": ["Operating System", "Computer Networks", "Software Engineering", "Web Technology", "Numerical Methods", "Management"],
            "5": ["Computer Graphics", "Network Programming", "Theory of Computation", "Artificial Intelligence", "Technical Writing", "E-Commerce"],
            "6": ["Mobile Application Development", "Information Security", "Cloud Computing", "Distributed System", "Project Work I", "Data Mining"],
            "7": ["Advanced Database", "Machine Learning", "Elective I (College-specific)", "Elective II (College-specific)", "Project Work II", "Internship"],
            "8": ["Research Methodology", "Elective III (College-specific)", "Elective IV (College-specific)", "Final Project / Thesis", "Comprehensive Viva"]
        },
        bsc_software_engineering: {
            "1": ["English I", "Mathematics I", "Computer Fundamentals and Applications", "Digital Logic", "Introduction to Software Engineering"],
            "2": ["English II", "Mathematics II", "C Programming", "Microprocessor and Computer Architecture", "Financial Accounting"],
            "3": ["Data Structures and Algorithms", "Object Oriented Programming in Java", "Probability and Statistics", "Database Management System", "System Analysis and Design"],
            "4": ["Operating System", "Computer Networks", "Software Engineering", "Web Technology", "Numerical Methods"],
            "5": ["Software Design and Modeling", "Network Programming", "Theory of Computation", "Software Quality Assurance", "Technical Writing"],
            "6": ["Mobile Application Development", "Information Security", "DevOps and Deployment", "Distributed System", "Project Work I"],
            "7": ["Advanced Software Architecture", "Machine Learning for Software", "Elective I (College-specific)", "Project Work II", "Internship"],
            "8": ["Research Methodology", "Elective II (College-specific)", "Elective III (College-specific)", "Final Project / Thesis"]
        },
        bachelor_of_computer_application_bca: {
            "1": ["English I", "Nepali I", "Mathematics I", "Computer Fundamentals and Applications", "Digital Logic", "Society and Technology"],
            "2": ["English II", "Nepali II", "Mathematics II", "C Programming", "Microprocessor and Computer Architecture", "Financial Accounting"],
            "3": ["Data Structures and Algorithms", "Object Oriented Programming in Java", "Probability and Statistics", "Database Management System", "System Analysis and Design", "Economics"],
            "4": ["Operating System", "Computer Networks", "Software Engineering", "Web Technology", "Numerical Methods", "Management"],
            "5": ["Computer Graphics", "Network Programming", ".NET Application Development", "Python Programming", "Artificial Intelligence", "Technical Writing"],
            "6": ["Mobile Application Development", "Information Security", "Cloud Computing", "PHP and Web Frameworks", "Project Work I", "E-Commerce"],
            "7": ["Advanced Database", "Machine Learning", "Elective I (College-specific)", "Elective II (College-specific)", "Project Work II", "Internship"],
            "8": ["Research Methodology", "Elective III (College-specific)", "Elective IV (College-specific)", "Final Project / Thesis", "Comprehensive Viva"]
        },
        bsc_data_science: {
            "1": ["English I", "Mathematics I", "Computer Fundamentals and Applications", "Statistics I", "Introduction to Data Science"],
            "2": ["English II", "Mathematics II", "C Programming", "Statistics II", "Financial Accounting"],
            "3": ["Data Structures and Algorithms", "Python for Data Science", "Probability and Statistics", "Database Management System", "Data Wrangling and Visualization"],
            "4": ["Operating System", "Computer Networks", "Machine Learning I", "Web Technology", "Numerical Methods"],
            "5": ["Big Data Fundamentals", "Machine Learning II", "Data Mining", "Artificial Intelligence", "Technical Writing"],
            "6": ["Deep Learning", "Information Security", "Cloud Computing for Data", "Natural Language Processing", "Project Work I"],
            "7": ["Advanced Database", "Time Series Analysis", "Elective I (College-specific)", "Project Work II", "Internship"],
            "8": ["Research Methodology", "Elective II (College-specific)", "Capstone Project / Thesis", "Ethics in Data Science"]
        },

        /* ========== Business ========== */
        bba_bachelor_of_business_administration: {
            "1": ["English I", "Microeconomics", "Financial Accounting I", "Principles of Management", "Business Mathematics I"],
            "2": ["English II", "Macroeconomics", "Financial Accounting II", "Business Communication", "Business Mathematics II"],
            "3": ["Business Law", "Cost and Management Accounting", "Fundamentals of Marketing", "Organizational Behavior", "Business Statistics"],
            "4": ["Financial Management", "Human Resource Management", "Nepalese Business Environment", "Research Methodology", "Taxation and Auditing"],
            "5": ["Banking and Insurance", "Entrepreneurship", "International Business", "Production and Operations Management", "Elective I (College-specific)"],
            "6": ["Consumer Behavior", "Investment and Portfolio Management", "E-Commerce", "Business Ethics and Corporate Governance", "Elective II (College-specific)"],
            "7": ["Strategic Management", "Project Management", "Elective III (College-specific)", "Summer Project / Internship", "Business Research Project"],
            "8": ["Capstone Project", "Elective IV (College-specific)", "Contemporary Issues in Management", "Leadership and Change Management"]
        },
        bsc_finance: {
            "1": ["English I", "Microeconomics", "Financial Accounting I", "Business Mathematics I", "Principles of Management"],
            "2": ["English II", "Macroeconomics", "Financial Accounting II", "Business Statistics", "Business Communication"],
            "3": ["Corporate Finance I", "Cost and Management Accounting", "Money and Banking", "Business Law", "Financial Mathematics"],
            "4": ["Corporate Finance II", "Investment Analysis", "Taxation", "Financial Markets and Institutions", "Research Methodology"],
            "5": ["Portfolio Management", "International Finance", "Risk Management", "Financial Econometrics", "Elective I (College-specific)"],
            "6": ["Derivatives and Alternative Investments", "Public Finance", "Entrepreneurial Finance", "Financial Modeling", "Elective II (College-specific)"],
            "7": ["Strategic Financial Management", "Internship", "Project Work I", "Elective III (College-specific)", "Financial Regulation"],
            "8": ["Capstone Project / Thesis", "Elective IV (College-specific)", "Contemporary Issues in Finance"]
        },
        bachelor_of_commerce: {
            "1": ["English I", "Microeconomics", "Financial Accounting I", "Business Mathematics I", "Business Studies"],
            "2": ["English II", "Macroeconomics", "Financial Accounting II", "Business Statistics", "Business Communication"],
            "3": ["Cost Accounting", "Business Law", "Fundamentals of Marketing", "Income Tax", "Banking and Finance"],
            "4": ["Auditing", "Financial Management", "Nepalese Business Environment", "Research Methodology", "Computer Applications in Business"],
            "5": ["Entrepreneurship", "Human Resource Management", "International Trade", "E-Commerce", "Elective I (College-specific)"],
            "6": ["Investment and Securities Markets", "Insurance and Risk Management", "Business Ethics", "Project Work I", "Elective II (College-specific)"],
            "7": ["Strategic Management", "Internship", "Project Work II", "Elective III (College-specific)", "Contemporary Business Issues"],
            "8": ["Capstone Project", "Elective IV (College-specific)", "Business Research Report"]
        },
        mba: {
            "1": ["Managerial Economics", "Financial Management", "Marketing Management", "Organizational Behavior", "Business Statistics and Research"],
            "2": ["Human Resource Management", "Operations Management", "Management Information System", "Business Environment", "Financial Accounting and Analysis"],
            "3": ["Strategic Management", "Entrepreneurship and Innovation", "International Business", "Elective I (Specialization)", "Research Methodology"],
            "4": ["Corporate Governance and Ethics", "Project Work / Thesis", "Elective II (Specialization)", "Elective III (Specialization)", "Leadership and Change Management"]
        },
        bsc_accounting: {
            "1": ["English I", "Microeconomics", "Financial Accounting I", "Business Mathematics I", "Principles of Management"],
            "2": ["English II", "Macroeconomics", "Financial Accounting II", "Business Statistics", "Business Communication"],
            "3": ["Cost Accounting", "Business Law", "Auditing I", "Income Tax", "Computer Applications in Accounting"],
            "4": ["Advanced Financial Accounting", "Auditing II", "Financial Management", "Research Methodology", "Nepalese Taxation"],
            "5": ["Management Accounting", "Public Sector Accounting", "Corporate Governance", "Accounting Information Systems", "Elective I (College-specific)"],
            "6": ["Advanced Auditing", "Forensic Accounting", "International Accounting Standards", "Project Work I", "Elective II (College-specific)"],
            "7": ["Strategic Management Accounting", "Internship", "Project Work II", "Elective III (College-specific)", "Contemporary Issues in Accounting"],
            "8": ["Capstone Project / Thesis", "Elective IV (College-specific)", "Professional Ethics for Accountants"]
        },

        /* ========== Arts & Humanities (8 semesters) ========== */
        ba_english: {
            "1": ["Compulsory English I", "Nepali I", "Introduction to Literature", "Academic Writing", "Phonetics and Phonology"],
            "2": ["Compulsory English II", "Nepali II", "European Classics", "Creative Writing", "Introduction to Linguistics"],
            "3": ["British Poetry I", "British Drama", "American Literature", "Discourse Analysis", "Elective I (College-specific)"],
            "4": ["British Poetry II", "British Fiction", "Literary Criticism", "Post-Colonial Literature", "Research Methodology"],
            "5": ["Modern English Literature", "Nepali Literature in Translation", "Gender and Literature", "Elective II (College-specific)", "Stylistics"],
            "6": ["Contemporary World Literature", "Drama and Performance Studies", "Language and Society", "Project Work I", "Elective III (College-specific)"],
            "7": ["Literary Theory", "Internship / Field Work", "Project Work II", "Elective IV (College-specific)", "Media and Communication"],
            "8": ["Thesis / Major Research Project", "Elective V (College-specific)", "Contemporary Literary Issues"]
        },
        ba_psychology: {
            "1": ["Compulsory English I", "Nepali I", "Introduction to Psychology", "General Psychology", "Statistics in Psychology I"],
            "2": ["Compulsory English II", "Nepali II", "Developmental Psychology", "Biological Psychology", "Statistics in Psychology II"],
            "3": ["Social Psychology", "Cognitive Psychology", "Psychological Testing", "Research Methods in Psychology", "Elective I (College-specific)"],
            "4": ["Abnormal Psychology", "Counseling Psychology", "Personality Psychology", "Experimental Psychology", "Community Psychology"],
            "5": ["Industrial and Organizational Psychology", "Health Psychology", "Educational Psychology", "Elective II (College-specific)", "Psychology of Learning"],
            "6": ["Forensic Psychology", "Positive Psychology", "Project Work I", "Elective III (College-specific)", "Cross-Cultural Psychology"],
            "7": ["Internship / Practicum", "Project Work II", "Elective IV (College-specific)", "Advanced Research Methods"],
            "8": ["Thesis / Major Research Project", "Elective V (College-specific)", "Contemporary Issues in Psychology"]
        },
        ba_sociology: {
            "1": ["Compulsory English I", "Nepali I", "Introduction to Sociology", "Sociology of Nepal", "Social Research Methods I"],
            "2": ["Compulsory English II", "Nepali II", "Sociological Theories", "Social Problems", "Social Research Methods II"],
            "3": ["Rural Sociology", "Urban Sociology", "Gender and Society", "Population Studies", "Elective I (College-specific)"],
            "4": ["Sociology of Education", "Political Sociology", "Economic Sociology", "Environment and Society", "Research Methodology"],
            "5": ["Sociology of Culture", "Medical Sociology", "Criminology", "Elective II (College-specific)", "Social Change and Development"],
            "6": ["Ethnicity and Identity", "Sociology of Media", "Project Work I", "Elective III (College-specific)", "Migration and Diaspora"],
            "7": ["Internship / Field Work", "Project Work II", "Elective IV (College-specific)", "Advanced Social Theory"],
            "8": ["Thesis / Major Research Project", "Elective V (College-specific)", "Contemporary Sociological Issues"]
        },
        ba_history: {
            "1": ["Compulsory English I", "Nepali I", "Ancient and Medieval History", "History of Nepal I", "Historical Methods I"],
            "2": ["Compulsory English II", "Nepali II", "Modern World History", "History of Nepal II", "Historical Methods II"],
            "3": ["History of South Asia I", "History of South Asia II", "Cultural History", "Archaeology and Heritage", "Elective I (College-specific)"],
            "4": ["History of Modern Nepal", "History of Europe", "Historiography", "Research Methodology", "Gender in History"],
            "5": ["Diplomatic History", "Economic History", "History of Ideas", "Elective II (College-specific)", "Oral History"],
            "6": ["Contemporary World Affairs", "Museum and Heritage Studies", "Project Work I", "Elective III (College-specific)", "Local History of Nepal"],
            "7": ["Internship / Field Work", "Project Work II", "Elective IV (College-specific)", "Advanced Historical Research"],
            "8": ["Thesis / Major Research Project", "Elective V (College-specific)", "Debates in Historical Studies"]
        },
        ba_political_science: {
            "1": ["Compulsory English I", "Nepali I", "Introduction to Political Science", "Political Theory I", "Nepalese Politics I"],
            "2": ["Compulsory English II", "Nepali II", "Political Theory II", "Nepalese Politics II", "International Relations I"],
            "3": ["Comparative Politics", "Public Administration", "Political Sociology", "Research Methods", "Elective I (College-specific)"],
            "4": ["International Relations II", "Foreign Policy Analysis", "Human Rights and Democracy", "Federalism and Local Governance", "Political Economy"],
            "5": ["South Asian Politics", "Conflict and Peace Studies", "Elective II (College-specific)", "Gender and Politics", "Public Policy"],
            "6": ["Geopolitics", "Political Thought in Nepal", "Project Work I", "Elective III (College-specific)", "Election and Party Politics"],
            "7": ["Internship / Field Work", "Project Work II", "Elective IV (College-specific)", "Advanced Political Analysis"],
            "8": ["Thesis / Major Research Project", "Elective V (College-specific)", "Contemporary Global Politics"]
        },

        /* ========== Medicine & Health Sciences ========== */
        mbbs: {
            "1": ["Anatomy I", "Physiology I", "Biochemistry I", "Community Medicine I", "Introduction to Medical Education"],
            "2": ["Anatomy II", "Physiology II", "Biochemistry II", "Microbiology I", "Pathology I"],
            "3": ["Pathology II", "Pharmacology I", "Microbiology II", "Community Medicine II", "Forensic Medicine"],
            "4": ["Pharmacology II", "Clinical Medicine I", "Surgery I", "Obstetrics and Gynecology I", "Pediatrics I"],
            "5": ["Clinical Medicine II", "Surgery II", "Obstetrics and Gynecology II", "Pediatrics II", "Ophthalmology"],
            "6": ["Clinical Medicine III", "Surgery III", "Orthopedics", "ENT", "Dermatology"],
            "7": ["Medicine Elective", "Surgery Elective", "Anesthesia", "Radiology", "Emergency Medicine"],
            "8": ["Internship / Clinical Rotation I", "Internship / Clinical Rotation II", "Research Project", "Medical Ethics Review"],
            "9": ["House Officer / Internship Continuation", "Community Posting", "Thesis / Log Book Completion"]
        },
        bds_dentistry: {
            "1": ["Dental Anatomy and Histology", "General Anatomy", "Physiology", "Biochemistry", "Oral Biology"],
            "2": ["General Pathology", "Microbiology", "Pharmacology", "Preclinical Operative Dentistry", "Dental Materials"],
            "3": ["Oral Pathology", "Periodontology I", "Conservative Dentistry I", "Prosthodontics I", "Community Dentistry"],
            "4": ["Conservative Dentistry II", "Prosthodontics II", "Periodontology II", "Oral Surgery I", "Orthodontics I"],
            "5": ["Oral Surgery II", "Orthodontics II", "Pediatric Dentistry", "Oral Medicine", "Radiology"],
            "6": ["Advanced Prosthodontics", "Advanced Oral Surgery", "Implantology Introduction", "Practice Management", "Research Methodology"],
            "7": ["Internship / Clinical Posting I", "Internship / Clinical Posting II", "Elective (College-specific)", "Comprehensive Case Report"],
            "8": ["Internship Continuation", "Thesis / Research Project", "Professional Ethics in Dentistry"]
        },
        bsc_nursing: {
            "1": ["Anatomy and Physiology", "Fundamentals of Nursing", "Nutrition", "Microbiology", "Psychology"],
            "2": ["Community Health Nursing I", "Medical-Surgical Nursing I", "Pharmacology", "Pathology", "English Communication"],
            "3": ["Medical-Surgical Nursing II", "Child Health Nursing I", "Health Assessment", "Genetics and Embryology", "Research and Biostatistics I"],
            "4": ["Child Health Nursing II", "Midwifery I", "Mental Health Nursing I", "Educational Science", "Computer in Nursing"],
            "5": ["Midwifery II", "Mental Health Nursing II", "Community Health Nursing II", "Leadership and Management", "Research and Biostatistics II"],
            "6": ["Emergency Nursing", "Critical Care Nursing", "Geriatric Nursing", "Nepalese Health System", "Project Work I"],
            "7": ["Internship / Clinical Practicum I", "Internship / Clinical Practicum II", "Elective (College-specific)", "Evidence-Based Practice"],
            "8": ["Capstone Project", "Professional Ethics", "Nursing Administration", "Quality in Health Care"]
        },
        bachelor_of_pharmacy: {
            "1": ["Pharmaceutical Chemistry I", "Pharmaceutics I", "Human Anatomy and Physiology", "Pharmaceutical Biology", "Pharmacy Practice I"],
            "2": ["Pharmaceutical Chemistry II", "Pharmaceutics II", "Biochemistry", "Pathophysiology", "Pharmacy Practice II"],
            "3": ["Pharmacognosy I", "Pharmaceutical Analysis I", "Microbiology", "Pharmacology I", "Dispensing Pharmacy"],
            "4": ["Pharmacognosy II", "Pharmaceutical Analysis II", "Pharmacology II", "Hospital and Community Pharmacy", "Pharmaceutical Jurisprudence"],
            "5": ["Biopharmaceutics and Pharmacokinetics", "Industrial Pharmacy", "Clinical Pharmacy I", "Pharmaceutical Biotechnology", "Research Methodology"],
            "6": ["Clinical Pharmacy II", "Pharmacy Management", "Cosmetic Science", "Quality Assurance", "Project Work I"],
            "7": ["Internship / Training I", "Internship / Training II", "Elective (College-specific)", "Pharmacoepidemiology"],
            "8": ["Thesis / Research Project", "Professional Ethics in Pharmacy", "Advanced Clinical Pharmacy"]
        },
        bsc_public_health: {
            "1": ["Introduction to Public Health", "Human Anatomy and Physiology", "Biostatistics I", "Microbiology", "Health Education and Promotion"],
            "2": ["Epidemiology I", "Environmental Health", "Nutrition", "Biostatistics II", "Sociology for Health"],
            "3": ["Epidemiology II", "Communicable Disease Control", "Maternal and Child Health", "Health Systems", "Research Methods I"],
            "4": ["Non-Communicable Disease Control", "Occupational Health", "Health Policy and Planning", "Demography", "Research Methods II"],
            "5": ["Reproductive Health", "Global Health", "Health Economics", "Program Planning and Evaluation", "Elective I (College-specific)"],
            "6": ["Disaster and Emergency Health", "Health Informatics", "Project Work I", "Elective II (College-specific)", "Qualitative Research"],
            "7": ["Internship / Field Practicum I", "Internship / Field Practicum II", "Project Work II", "Elective III (College-specific)"],
            "8": ["Capstone Thesis / Research Project", "Ethics in Public Health", "Leadership in Health Organizations"]
        }
    }
};

/** Legacy slugs (trailing underscore from program names like "BIT)") still resolve. */
(function registerProgramSlugAliases() {
    const sem = window.AttendXCurriculum.subjectsByProgramAndSemester;
    const aliases = {
        bachelor_in_information_technology_bit_: "bachelor_in_information_technology_bit",
        bachelor_of_computer_application_bca_: "bachelor_of_computer_application_bca",
        bba_bachelor_of_business_administration_: "bba_bachelor_of_business_administration",
        bds_dentistry_: "bds_dentistry"
    };
    Object.entries(aliases).forEach(function ([wrong, correct]) {
        if (sem[correct] && !sem[wrong]) {
            sem[wrong] = sem[correct];
        }
    });
})();
