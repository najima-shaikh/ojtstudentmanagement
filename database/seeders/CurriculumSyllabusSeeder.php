<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\CurriculumChapter;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class CurriculumSyllabusSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::current();
        $classes = SchoolClass::orderBy('numeric_level')->get()->keyBy('numeric_level');
        $subjects = Subject::all()->keyBy('code');
        $teachers = Teacher::orderBy('teacher_code')->get();

        // 6 Core Subjects for every Class (5th to 10th), 4 structured Units per subject (144 chapters total)
        // Structured in SPPU-style Unit / Course Objectives / Key Topics format adapted for Pune/Maharashtra Classes 5th-10th.
        $syllabus = [
            5 => [
                'MATH-01' => [
                    ['Number System & Roman Numerals', 'Understand place value up to crores and Roman numeral conventions.', 'Roman numerals, Large numbers, Rounding off, Comparing numbers'],
                    ['Fractions & Decimals', 'Perform arithmetic operations on fractions and decimal values.', 'Like & unlike fractions, Decimal place value, Addition & subtraction'],
                    ['Geometry: Angles & Circles', 'Identify angle types and basic circle terminology.', 'Protractor usage, Acute/obtuse/right angles, Radius, Diameter, Chord'],
                    ['Perimeter, Area & Measurement', 'Calculate perimeter and area of regular shapes and convert units.', 'Length/mass/capacity units, Perimeter of polygons, Area of rectangle & square'],
                ],
                'SCI-01' => [
                    ['Our Earth & Solar System', 'Explain planetary motion, rotation, and revolution.', 'Planets, Earth rotation & revolution, Day & night, Seasons'],
                    ['Living World & Food Chains', 'Classify plants, animals, and food dependencies.', 'Photosynthesis, Herbivores/carnivores, Food web, Environmental balance'],
                    ['States of Matter & Energy', 'Distinguish solids, liquids, gases, and forms of energy.', 'Evaporation, Condensation, Renewable energy, Force & work'],
                    ['Human Body & Infectious Diseases', 'Describe major organ systems and disease prevention.', 'Digestive system, Balanced diet, Microorganisms, Hygiene & vaccination'],
                ],
                'ENG-01' => [
                    ['Prose & Reading Comprehension', 'Read narrative passages fluently and answer inferential questions.', 'Main idea identification, Vocabulary in context, Summary writing'],
                    ['Poetry Appreciation & Rhythm', 'Identify rhyme scheme, imagery, and moral themes in poems.', 'Stanza comprehension, Figures of speech, Recitation skills'],
                    ['Functional Grammar Fundamentals', 'Apply core grammar rules accurately in sentences.', 'Nouns, Pronouns, Verbs, Tenses (simple), Prepositions & articles'],
                    ['Guided Composition & Letter Writing', 'Compose structured paragraphs and informal letters.', 'Paragraph building, Picture composition, Friendly letter format'],
                ],
                'HIN-01' => [
                    ['गद्य पाठ एवं बोध (Prose Reading)', 'कहानियों का सस्वर वाचन एवं मुख्य विचार समझना।', 'पाठ वाचन, शब्दार्थ, प्रश्नोत्तर, नैतिक शिक्षा'],
                    ['पद्य एवं कविता भावार्थ (Poetry)', 'कविताओं की लय, तुक एवं भावार्थ को समझना।', 'कविता वाचन, सरलार्थ, समानार्थी शब्द'],
                    ['व्याकरण आधार (Basic Grammar)', 'संज्ञा, सर्वनाम, विशेषण और क्रिया का सही प्रयोग।', 'वर्ण विचार, लिंग, वचन, विलोम शब्द, मुहावरे'],
                    ['रचनात्मक लेखन (Composition)', 'सरल अनुच्छेद और पत्र लेखन का अभ्यास।', 'अनुच्छेद लेखन, चित्र वर्णन, अनौपचारिक पत्र'],
                ],
                'MAR-01' => [
                    ['गद्य वाचन व आकलन (Prose)', 'मराठी उतारे वाचून प्रश्नांची अचूक उत्तरे देणे.', 'पाठाचे वाचन, शब्दसंग्रह, कथाबोध'],
                    ['कविता व भावगीते (Poetry)', 'कवितांची चाल व आशय समजावून घेणे.', 'यमक शब्द, कविता गायन, भावार्थ'],
                    ['मराठी व्याकरण मूलतत्त्वे (Grammar)', 'नाम, सर्वनाम, विशेषण व क्रियापद ओळखणे.', 'लिंग, वचन, समानार्थी व विरुद्धार्थी शब्द'],
                    ['निबंध व पत्रलेखन (Writing Skills)', 'सोप्या भाषेत निबंध व पत्र लिहिणे.', 'निबंध लेखन, संवाद लेखन, घरगुती पत्र'],
                ],
                'SST-01' => [
                    ['Evolution of Early Humans', 'Trace human evolution from stone age to settled farming.', 'Stone tools, Agriculture, Discovery of fire, River valley life'],
                    ['Our Constitution & Civics Basics', 'Recognize fundamental rights, duties, and rules of society.', 'Rules in community, Equality, Cooperation, Civic sense'],
                    ['Maps, Directions & Continents', 'Read maps using scale, symbols, and cardinal directions.', 'Globe, Latitudes & longitudes basics, Continents & oceans'],
                    ['Maharashtra Heritage & Festivals', 'Appreciate regional history, geography, and cultural diversity.', 'Forts of Maharashtra, Folk arts, Unity in diversity'],
                ],
            ],
            6 => [
                'MATH-01' => [
                    ['Integers, HCF & LCM', 'Operate on signed integers and compute HCF/LCM.', 'Number line, Prime factorization, Divisibility tests, HCF & LCM'],
                    ['Ratio, Proportion & Percentage', 'Solve proportional reasoning and percentage word problems.', 'Unitary method, Equivalent ratios, Profit & loss basics'],
                    ['Introduction to Algebra', 'Translate verbal statements into algebraic expressions and equations.', 'Variables & constants, Linear equations in one variable'],
                    ['Symmetry, Triangles & 3D Shapes', 'Classify triangles and identify symmetry and solid nets.', 'Types of triangles, Quadrilaterals, Faces/edges/vertices, Bar graphs'],
                ],
                'SCI-01' => [
                    ['Natural Resources & Environment', 'Explain air, water, and soil conservation practices.', 'Atmosphere layers, Water cycle, Soil types, Conservation'],
                    ['Diversity in Living Things', 'Classify plants and animals based on structural traits.', 'Herbs/shrubs/trees, Vertebrates & invertebrates, Adaptation'],
                    ['Motion, Force & Simple Machines', 'Differentiate motion types and explain simple machines.', 'Linear/circular motion, Lever, Pulley, Inclined plane, Wedge'],
                    ['Light, Sound & Magnetism', 'Demonstrate reflection, shadows, sound waves, and magnets.', 'Transparent/opaque, Shadow formation, Properties of magnets'],
                ],
                'ENG-01' => [
                    ['Literature & Narrative Prose', 'Analyze plot, characters, and conflict in short stories.', 'Character traits, Inference, Summarizing chapters'],
                    ['Poetry Devices & Expression', 'Interpret similes, metaphors, and alliteration in verse.', 'Poetic devices, Theme discussion, Creative phrasing'],
                    ['Intermediate English Grammar', 'Use tenses, adjectives, adverbs, and conjunctions fluently.', 'Continuous & perfect tenses, Degrees of comparison, Clauses'],
                    ['Formal/Informal Writing & Reports', 'Draft notices, diary entries, and structured essays.', 'Notice writing, Diary entry, Descriptive essay, Story completion'],
                ],
                'HIN-01' => [
                    ['साहित्यिक गद्य पाठ (Literature Prose)', 'कहानी और संस्मरण के भाव तथा संदेश का विश्लेषण।', 'पाठ्य बोध, चरित्र चित्रण, कठिन शब्द'],
                    ['कविता एवं दोहे (Poetry & Couplets)', 'कविताओं व दोहों में निहित जीवन मूल्य समझना।', 'प्रसंग सहित व्याख्या, काव्य सौंदर्य'],
                    ['व्याकरण संवर्धन (Grammar)', 'काल, कारक, उपसर्ग एवं प्रत्यय का अभ्यास।', 'उपसर्ग-प्रत्यय, संधि परिचय, वाक्य भेद'],
                    ['संवाद एवं निबंध लेखन (Writing)', 'विभिन्न विषयों पर तर्कसंगत लेखन करना।', 'औपचारिक पत्र, संवाद लेखन, निबंध'],
                ],
                'MAR-01' => [
                    ['कथा व निबंध वाचन (Prose)', 'मराठी साहित्यातील कथांचा आस्वाद व आकलन.', 'मुख्य कल्पना, शब्दार्थ, प्रश्नोत्तर'],
                    ['संतकाव्य व आधुनिक कविता', 'कवितांचे रसग्रहण व आशयलेखन.', 'भावार्थ, अलंकारिक शब्द, कविता पाठांतर'],
                    ['व्याकरण अभ्यास (Grammar)', 'काळ, विरामचिन्हे व वाक्प्रचारांचा वापर.', 'काळाचे प्रकार, म्हणी, वाक्प्रचार, शुद्धलेखन'],
                    ['उपयोजित लेखन (Applied Writing)', 'कथाबीजावरून कथा व पत्रलेखन करणे.', 'कथा लेखन, निबंध, मागणी/विनंती पत्र'],
                ],
                'SST-01' => [
                    ['Ancient Indian Civilizations', 'Explore Harappan, Vedic, and Mauryan periods.', 'Indus Valley town planning, Vedic culture, Janapadas, Ashoka'],
                    ['Local Self-Government', 'Describe functioning of Gram Panchayat and Municipal bodies.', 'Gram Sabha, Zilla Parishad, Nagar Panchayat, Elections'],
                    ['Earth Movements & Climate', 'Connect Earth tilt to seasons and climate zones.', 'Rotation, Revolution, Temperature zones, Weather instruments'],
                    ['Rocks, Minerals & Oceans', 'Identify major rock types and ocean significance.', 'Igneous/sedimentary/metamorphic rocks, Hydrosphere, Energy resources'],
                ],
            ],
            7 => [
                'MATH-01' => [
                    ['Rational Numbers & Indices', 'Apply laws of exponents and rational number operations.', 'Laws of indices, Square roots, Operations on rational numbers'],
                    ['Algebraic Identities & Equations', 'Expand algebraic expressions and solve linear equations.', 'Factorization basics, (a+b)², (a-b)², Word problems'],
                    ['Direct/Inverse Proportion & Interest', 'Calculate simple interest and proportional quantities.', 'Simple Interest, Partnership basics, Direct & inverse variation'],
                    ['Congruence, Circles & Statistics', 'Apply congruence criteria and compute statistical averages.', 'Congruent triangles, Arc & chord, Mean, Joint bar graph'],
                ],
                'SCI-01' => [
                    ['Nutrition & Transport in Living Organisms', 'Explain plant/animal nutrition and vascular transport.', 'Autotrophic/heterotrophic, Xylem & phloem, Blood circulation'],
                    ['Physical & Chemical Changes', 'Distinguish reversible physical changes from chemical reactions.', 'Elements/compounds/mixtures, Acids & bases, Corrosion'],
                    ['Heat, Static Electricity & Sound', 'Analyze heat transfer modes and sound wave properties.', 'Conduction/convection/radiation, Electroscope, Pitch & frequency'],
                    ['Cell Structure & Natural Phenomena', 'Identify cell organelles and explain disasters safely.', 'Plant vs animal cell, Organelles, Lightning & disaster management'],
                ],
                'ENG-01' => [
                    ['Critical Reading & Prose Analysis', 'Evaluate author viewpoint and literary themes.', 'Argument tracking, Tone & mood, Unseen passages'],
                    ['Poetry Appreciation & Paraphrasing', 'Paraphrase poetic stanzas and identify figurative language.', 'Personification, Imagery, Central idea'],
                    ['Applied Grammar & Voice', 'Transform sentences between active/passive voice and direct/indirect speech.', 'Active/passive voice, Reported speech, Modal auxiliaries'],
                    ['Persuasive & Report Writing', 'Write book reviews, formal emails, and event reports.', 'Email etiquette, News report, Speech drafting'],
                ],
                'HIN-01' => [
                    ['गद्य विश्लेषण (Prose Analysis)', 'लेखक के दृष्टिकोण एवं सामाजिक संदेश की पहचान।', 'संस्मरण, निबंध, एकांकी, सारांश लेखन'],
                    ['काव्य धारा एवं भाव', 'विभिन्न रसों और जीवन मूल्यों पर आधारित कविताएँ।', 'पद्यांश व्याख्या, अलंकार परिचय'],
                    ['मध्यम व्याकरण (Grammar)', 'समास, वाच्य, अव्यय एवं वाक्य रूपांतरण।', 'अव्यय भेद, संधि, समास परिचय, विराम चिह्न'],
                    ['प्रभावी लेखन कौशल', 'रिपोर्ट, विज्ञापन एवं औपचारिक पत्र लेखन।', 'सूचना लेखन, विज्ञापन, औपचारिक पत्र, निबंध'],
                ],
                'MAR-01' => [
                    ['साहित्य परिचय (Prose)', 'वैचारिक व ललित गद्य पाठांचे चिकित्सक वाचन.', 'आशय संकलन, स्वमत लेखन'],
                    ['कविता रसग्रहण (Poetry)', 'काव्यसौंदर्य व कवींच्या भावनांचे विश्लेषण.', 'ओळींचा अर्थ, रसग्रहण, यमक व अनुप्रास'],
                    ['व्याकरण विकास (Grammar)', 'प्रयोग, समास व शब्दांच्या जातींचा सखोल अभ्यास.', 'नाम-क्रियापद संबंध, शुद्धलेखन नियम, वाक्प्रचार'],
                    ['लेखन कौशल्य (Composition)', 'जाहिरात, बातमी व औपचारिक पत्रलेखन.', 'बातमी लेखन, जाहिरात लेखन, निबंध'],
                ],
                'SST-01' => [
                    ['Medieval India & Maratha Empire', 'Analyze rise of Shivaji Maharaj and administrative reforms.', 'Pre-Shivaji India, Swarajya foundation, Ashta Pradhan, Expansion'],
                    ['Indian Constitution & Preamble', 'Understand foundational principles of the Indian Constitution.', 'Sovereignty, Secularism, Fundamental Rights, Directive Principles'],
                    ['Air Pressure, Winds & Soils', 'Explain wind patterns, humidity, and soil conservation.', 'Planetary winds, Clouds & rainfall, Soil erosion, Tides'],
                    ['Agriculture & Human Settlements', 'Compare settlement types and agricultural practices.', 'Subsistence vs commercial farming, Rural/urban patterns, Tourism'],
                ],
            ],
            8 => [
                'MATH-01' => [
                    ['Rational & Irrational Numbers', 'Represent irrational numbers and compare real number sets.', 'Number line representation, Decimal expansion, Surds intro'],
                    ['Parallel Lines & Transversals', 'Prove angle relationships formed by parallel lines.', 'Corresponding, alternate & interior angles, Constructions'],
                    ['Polynomials, Factorization & Expansion', 'Factorize quadratic trinomials and apply expansion formulas.', 'Expansion formulae, Splitting middle term, Algebraic fractions'],
                    ['Quadrilaterals, Surface Area & Compound Interest', 'Compute compound interest and 3D volume/surface area.', 'Compound Interest, Cylinder/cone/sphere basics, Quadrilaterals'],
                ],
                'SCI-01' => [
                    ['Living World & Microorganisms', 'Classify microbes and understand immunity and health.', 'Five kingdom classification, Bacteria/fungi/viruses, Diseases'],
                    ['Force, Pressure & Current Electricity', 'Apply pressure laws and analyze basic electric circuits.', 'Buoyant force, Archimedes principle, Electric cells, Magnetism'],
                    ['Metals, Non-Metals & Chemical Change', 'Differentiate metallic properties and chemical equations.', 'Physical/chemical properties, Alloys, Chemical equations, Pollution'],
                    ['Light Reflection, Ecosystems & Sound', 'Explain mirror laws, human eye, and ecosystem dynamics.', 'Laws of reflection, Human ear/eye, Food web, Biomes'],
                ],
                'ENG-01' => [
                    ['Literary Prose & Critical Thinking', 'Synthesize themes and write analytical responses.', 'Fiction & non-fiction, Character evolution, Note-making'],
                    ['Modern & Classical Poetry', 'Examine poetic structure, metaphor, irony, and symbolism.', 'Critical appreciation, Comparative poetry analysis'],
                    ['Advanced Grammar & Synthesis', 'Combine clauses and master conditional and tense forms.', 'Simple/compound/complex sentences, Gerunds, Question tags'],
                    ['Academic & Workplace Writing', 'Draft formal reports, expansion of ideas, and articles.', 'Expansion of proverb, Article writing, Interview questions'],
                ],
                'HIN-01' => [
                    ['उच्च प्राथमिक गद्य साहित्य', 'उपन्यास अंश, निबंध एवं यात्रा वृत्तांत का अध्ययन।', 'भाव-विश्लेषण, उद्देश्य, आलोचनात्मक प्रश्न'],
                    ['काव्य सौंदर्य व अलंकार', 'अलंकार, छंद एवं काव्य भावनाओं का विश्लेषण।', 'अनुप्रास, यमक, उपमा, रूपक अलंकार'],
                    ['व्याकरण एवं वाक्य संरचना', 'रचना व अर्थ के आधार पर वाक्य भेद एवं मुहावरे।', 'पद परिचय, वाच्य, संधि विच्छेद, लोकोक्तियाँ'],
                    ['सृजनात्मक व औपचारिक लेखन', 'निबंध, पत्र, सार लेखन व कथा लेखन।', 'व्यावसायिक पत्र, प्रतिवेदन, निबंध लेखन'],
                ],
                'MAR-01' => [
                    ['साहित्याचा चिकित्सक अभ्यास', 'कथा, ललित लेख व चरित्र पाठांचे सखोल आकलन.', 'स्वमत, निष्कर्ष लेखन, शब्दसामर्थ्य'],
                    ['काव्य रसग्रहण व आशय', 'कवितांची मध्यवर्ती कल्पना व काव्यसौंदर्य.', 'रसग्रहण मुद्दे, अलंकार ओळख'],
                    ['व्याकरण प्रभुत्व', 'अलंकार, समास, प्रयोग व वाक्यप्रकार.', 'वाक्यरूपांतर, शुद्धलेखन, म्हणी व वाक्प्रचार'],
                    ['उपयोजित मराठी लेखन', 'वृत्तांत लेखन, पत्रलेखन व निबंध प्रकार.', 'वृत्तांत, औपचारिक पत्र, कल्पनात्मक निबंध'],
                ],
                'SST-01' => [
                    ['Modern Indian History & Freedom Struggle', 'Trace British expansion through 1857 and National Movement.', 'Colonialism, Revolt of 1857, Gandhian Era, Independence 1947'],
                    ['Parliament, Judiciary & Executive', 'Explain separation of powers in Indian democracy.', 'Lok Sabha/Rajya Sabha, President & PM, Supreme Court, State Govt'],
                    ['Local Time, Interior of Earth & Humidity', 'Calculate time zones and explain Earth internal layers.', 'Crust/mantle/core, Standard time, Condensation, Ocean currents'],
                    ['Land Use, Industries & Population', 'Evaluate industrial distribution and demographic trends.', 'Types of land use, Industrial factors, Population density'],
                ],
            ],
            9 => [
                'MATH-01' => [
                    ['Sets, Real Numbers & Polynomials', 'Perform set operations, surd simplification, and polynomial division.', 'Venn diagrams, Surds, Remainder & Factor theorem'],
                    ['Linear Equations & Ratio-Proportion', 'Solve simultaneous equations and continued proportion problems.', 'Simultaneous linear equations, Theorems on equal ratios'],
                    ['Coordinate Geometry & Trigonometry', 'Plot points, find quadrants, and compute basic trig ratios.', 'Distance basics, Sine/cosine/tangent ratios, Trigonometric identities'],
                    ['Triangles, Circles & Surface Areas', 'Prove geometric theorems and solve mensuration problems.', 'Similarity intro, Circle properties, Cone/sphere surface area & volume'],
                ],
                'SCI-01' => [
                    ['Laws of Motion & Work-Energy', 'Apply Newton laws, kinematic equations, and energy conservation.', 'v=u+at, Momentum, Kinetic & potential energy, Power'],
                    ['Current Electricity, Sound & Optics', 'Apply Ohm law, mirror equations, and wave acoustics.', 'Resistance, Series/parallel circuits, Concave/convex mirrors, Echo'],
                    ['Matter, Atomic Structure & Acids-Bases', 'Explain mole concept, valency, and pH scale.', 'Avogadro number, Electronic configuration, Neutralization, Salts'],
                    ['Life Processes, Heredity & Ecology', 'Describe plant/human systems, DNA basics, and energy flow.', 'Tissues, Excretion, Nervous coordination, Carbon/nitrogen cycles'],
                ],
                'ENG-01' => [
                    ['SSC-Style Prose & Appreciation', 'Analyze unseen and textbook prose for factual and personal response.', 'Flow charts, Web diagrams, Personal response writing'],
                    ['Poetry Appreciation Framework', 'Write structured appreciation covering title, poet, rhyme, and theme.', 'Poetic devices, Central idea, Critical tone'],
                    ['Grammar & Language Study', 'Master transformation of sentences, tenses, and word formation.', 'Direct/indirect, Active/passive, Clauses, Infinitives/participles'],
                    ['Writing Skills & Verbal/Non-Verbal', 'Convert pie charts/tables to paragraphs and draft formal letters.', 'Information transfer, Speech, View/counterview, Report'],
                ],
                'HIN-01' => [
                    ['गद्य विभाग (पाठ्य एवं अपठित)', 'पाठ्य गद्य एवं अपठित गद्यांश का गहन बोध।', 'आकृति पूर्ण करना, स्वमत, शब्द संपदा'],
                    ['पद्य विभाग एवं भावार्थ', 'कविता की पंक्तियों की सरल व्याख्या एवं मुद्देवार विश्लेषण।', 'काव्य पंक्तियों का भावार्थ, कवि परिचय'],
                    ['भाषा अध्ययन (व्याकरण)', 'संधि, काल, वाच्य, कारक एवं वाक्य शुद्धिकरण।', 'संधि, अव्यय, सहायक क्रिया, प्रेरणार्थक क्रिया'],
                    ['उपयोजित लेखन (Writing Skills)', 'पत्र, गद्य आकलन, वृत्तांत, विज्ञापन एवं निबंध।', 'वृत्तांत लेखन, कहानी लेखन, निबंध प्रकार'],
                ],
                'MAR-01' => [
                    ['गद्य आकलन व स्वमत', 'पाठ्य व अपठित उताऱ्यांवर आधारित चिकित्सक उत्तरे.', 'आकृतीबंध, स्वमत अभिव्यक्ती, शब्दार्थ'],
                    ['पद्य रसग्रहण व आशय', 'कवितांचा मुद्देनिहाय रसग्रहण अभ्यास.', 'ओळींचा अर्थ, कवींची भाषाशैली, काव्यसौंदर्य'],
                    ['व्याकरण व भाषाभ्यास', 'समास, शब्दसिद्धी, वाक्यप्रकार व शुद्धलेखन.', 'वाक्यरूपांतर, वाक्प्रचार, विरामचिन्हे'],
                    ['उपयोजित लेखन (SSC Pattern)', 'पत्र, सारांश, जाहिरात, बातमी व निबंध लेखन.', 'सारांश लेखन, कथालेखन, वैचारिक निबंध'],
                ],
                'SST-01' => [
                    ['Post-Independence India & Cold War', 'Analyze nation building, economic planning, and global politics.', '1961-2000 India, Economic liberalization, UN & International Peace'],
                    ['India’s Foreign Policy & Security', 'Examine defense structure, human rights, and diplomacy.', 'Non-alignment, SAARC, Human rights, Democratic challenges'],
                    ['Endogenetic & Exogenetic Movements', 'Explain earthquakes, volcanoes, weathering, and landforms.', 'Fold/block mountains, River/glacier/wind erosion, Precipitation'],
                    ['Urbanisation, Trade & Tourism', 'Evaluate economic geography of transport, trade, and tourism.', 'Smart cities, Balance of trade, Eco-tourism, Map reading'],
                ],
            ],
            10 => [
                'MATH-01' => [
                    ['Linear Equations & Quadratic Equations', 'Solve 2-variable systems (Cramer rule) and quadratic equations.', 'Graphical method, Cramer rule, Discriminant, Completing square'],
                    ['Arithmetic Progression, Finance & Probability', 'Compute nth term, GST/shares, and event probability.', 'AP sum formulas, GST & Mutual funds, Sample space & probability'],
                    ['Similarity, Pythagoras & Circle Theorems', 'Prove and apply BPT, Apollonius, and tangent-secant theorems.', 'BPT, Similarity tests, Cyclic quadrilateral, Tangent theorem'],
                    ['Coordinate Geometry, Trigonometry & Mensuration', 'Use section/slope formulas, trig proofs, and frustum volume.', 'Distance & section formula, Trigonometric proofs, Sector & frustum'],
                ],
                'SCI-01' => [
                    ['Gravitation, Periodic Table & Reactions', 'Apply Newton gravitation, Kepler laws, and modern periodic trends.', 'Escape velocity, Mendeleev/Modern table, Balancing reactions, Redox'],
                    ['Heat, Light Refraction, Lenses & Metallurgy', 'Solve lens formula problems and explain metal extraction.', 'Specific heat, Snell law, Eye defects, Reactivity series, Carbon compounds'],
                    ['Heredity, Life Processes & Cell Biology', 'Explain protein synthesis, evolution, mitosis/meiosis, and energy.', 'DNA/RNA transcription, Darwinism, ATP production, Reproductive health'],
                    ['Green Energy, Biotechnology & Disaster Mgmt', 'Evaluate sustainable energy, stem cells, and social health.', 'Solar/wind/nuclear plants, Cloning/GM crops, Cyber stress & disaster plan'],
                ],
                'ENG-01' => [
                    ['Board Prose & Critical Comprehension', 'Extract factual/inferential meaning and compose personal responses.', 'Textual & unseen passages, Summary writing, Vocabulary'],
                    ['Board Poetry Appreciation', 'Master full poem appreciation with poetic devices and theme.', 'Rhyme scheme, Figures of speech, Central theme'],
                    ['Language Study & Error Correction', 'Perform accurate grammar transformations at board level.', 'Synthesis, Transformation, Not only...but also, No sooner...than'],
                    ['Advanced Writing Skills', 'Write formal/informal letters, reports, speeches, and stories.', 'Expansion of theme, News report, Developing a story, Interview'],
                ],
                'HIN-01' => [
                    ['गद्य विश्लेषण एवं अपठित बोध', 'बोर्ड परीक्षा पैटर्न के अनुसार पठित व अपठित गद्यांश हल करना।', 'संजाल पूर्ण करना, स्वमत, भावार्थ'],
                    ['पद्य विश्लेषण एवं रसास्वादन', 'कविताओं का केंद्रीय भाव एवं मुद्देवार रसास्वादन।', 'कवि, रचना प्रकार, पसंदीदा पंक्तियाँ, अर्थ'],
                    ['संपूर्ण व्याकरण अभ्यास', 'संधि, अव्यय, काल, वाच्य एवं वाक्य रचना शुद्धिकरण।', 'शब्द भेद, सहायक क्रिया, कारक, मुहावरे'],
                    ['बोर्ड उपयोजित लेखन', 'पत्र, गद्य आकलन, वृत्तांत, विज्ञापन व निबंध।', 'औपचारिक पत्र, कहानी, आत्मवृत्त/निबंध'],
                ],
                'MAR-01' => [
                    ['पठित व अपठित गद्य (Board Pattern)', 'आकृतीबंध, कारणे व स्वमत प्रश्नांची अचूक उत्तरे.', 'गद्य आकलन, शब्दसंपत्ती, टिपा'],
                    ['पद्य आकलन व रसग्रहण', 'कवितांचे अचूक रसग्रहण व काव्यसौंदर्य विश्लेषण.', 'कविता मुद्दे, भावार्थ, अर्थनिर्णयन'],
                    ['व्याकरण व भाषासौंदर्य', 'समास, शब्दसिद्धी, वाक्यरूपांतर व लेखननियम.', 'वाक्प्रचार, शुद्धलेखन, विरामचिन्हे'],
                    ['उपयोजित लेखन विभाग', 'पत्र, सारांश, जाहिरात, बातमी, कथा व निबंध.', 'वैचारिक/आत्मकथनात्मक निबंध, औपचारिक पत्र'],
                ],
                'SST-01' => [
                    ['Historiography, Art & Applied History', 'Understand historical research traditions, heritage, and media.', 'Western/Indian historiography, Mass media, Sports & tourism history'],
                    ['Indian Democracy, Elections & Movements', 'Evaluate constitutional working, parties, and civic movements.', 'Election Commission, Political parties, Social/political movements'],
                    ['India & Brazil — Comparative Geography', 'Compare physiography, climate, drainage, and economy.', 'Location & extent, Amazon vs Ganga, Flora/fauna, Population'],
                    ['Economy, Occupations & Tourism', 'Analyze transport, communication, and trade of India & Brazil.', 'Primary/secondary/tertiary sectors, Transport networks, Map marking'],
                ],
            ],
        ];

        $teacherCount = max(1, $teachers->count());
        $created = 0;

        foreach ($syllabus as $level => $subjectMap) {
            $cls = $classes->get($level);
            if (!$cls) {
                continue;
            }

            $sIdx = 0;
            foreach ($subjectMap as $subCode => $chapters) {
                $subject = $subjects->get($subCode);
                if (!$subject) {
                    continue;
                }

                $teacher = $teachers[($level + $sIdx) % $teacherCount] ?? null;

                foreach ($chapters as $ci => [$title, $objectives, $topics]) {
                    $chNum = $ci + 1;
                    $status = $chNum === 1 ? 'completed' : ($chNum === 2 ? 'in_progress' : 'pending');
                    $pct = $chNum === 1 ? 100 : ($chNum === 2 ? 55 : 0);

                    CurriculumChapter::updateOrCreate(
                        [
                            'academic_year_id' => $year->id,
                            'school_class_id' => $cls->id,
                            'subject_id' => $subject->id,
                            'chapter_number' => $chNum,
                        ],
                        [
                            'teacher_id' => $teacher?->id,
                            'title' => "Unit {$chNum}: {$title}",
                            'learning_objectives' => $objectives,
                            'topics' => $topics,
                            'status' => $status,
                            'completion_percentage' => $pct,
                            'completed_at' => $status === 'completed' ? now()->subDays(10)->toDateString() : null,
                        ]
                    );
                    $created++;
                }
                $sIdx++;
            }
        }
    }
}
