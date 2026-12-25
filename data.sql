USE money_tracker;
SELECT DATABASE();
SELECT * FROM money_tracker.categories;
INSERT IGNORE INTO categories (name , description)
VALUES 
('Alimentation','Dépenses alimentaires'),
('Transport','Frais de déplacement'),
('Logement','Loyer et factures'),
('Santé','Frais médicaux'),
('Salaire','Revenus professionnels'),
('Loisirs'	,'Activités et divertissements');
SELECT * FROM categories;
SELECT COUNT(*) FROM categories;
INSERT IGNORE INTO money_tracker.transactions (amount, description, type, transaction_data, categoryid)
VALUES
(5000.00, 'Salaire octobre', 'income', '2026-10-01', 5),
(250.50, 'Courses alimentaires', 'expense', '2026-10-05', 1),
(1500.00, 'Loyer octobre', 'expense', '2026-10-06', 3),
(50.00, 'Taxi', 'expense', '2026-10-12', 2),
(300.00, 'Consultation médicale', 'expense', '2026-10-15', 4),
(120.00, 'Cinéma', 'expense', '2026-10-20', 6),
(200.00, 'Facture internet', 'expense', '2026-10-22', 3),
(85.00, 'Restaurant', 'expense', '2026-10-24', 1),
(1000.00, 'Mission freelance', 'income', '2026-10-27', 5),
(150.00, 'Carburant', 'expense', '2026-10-29', 2),
(5000.00, 'Salaire novembre', 'income', '2026-11-01', 5),
(1500.00, 'Loyer novembre', 'expense', '2026-11-03', 3),
(450.00, 'Courses mensuelles', 'expense', '2026-11-08', 1),
(90.00, 'Médicaments', 'expense', '2026-11-10', 4),
(600.00, 'Prime professionnelle', 'income', '2026-11-15', 5),
(200.00, 'Abonnement transport', 'expense', '2026-11-17', 2),
(350.00, 'Achat jeux vidéo', 'expense', '2026-11-20', 6),
(180.00, 'Facture électricité', 'expense', '2026-11-22', 3),
(65.00, 'Déjeuner', 'expense', '2026-11-25', 1),
(750.00, 'Projet freelance', 'income', '2026-11-28', 5),
(5000.00, 'Salaire décembre', 'income', '2026-12-01', 5),
(1500.00, 'Loyer décembre', 'expense', '2026-12-02', 3),
(40.00, 'Transport bus', 'expense', '2026-12-03', 2),
(320.00, 'Courses alimentaires', 'expense', '2026-12-04', 1),
(250.00, 'Consultation dentiste', 'expense', '2026-12-05', 4),
(180.00, 'Sortie entre amis', 'expense', '2026-12-06', 6),
(800.00, 'Prime de fin de projet', 'income', '2026-12-08', 5),
(110.00, 'Facture eau', 'expense', '2026-12-10', 3),
(70.00, 'Restaurant', 'expense', '2026-12-12', 1),
(550.00, 'Voyage weekend', 'expense', '2026-12-14', 6),
(25.00, 'Taxi centre-ville', 'expense', '2026-12-15', 2);

SELECT * FROM money_tracker.transactions;
DESCRIBE money_tracker.transactions;
-- Correction du montant du salaire d'octobre
UPDATE money_tracker.transactions
SET amount = 5500.00
WHERE id = 134;
DELETE FROM money_tracker.transactions
WHERE id = 164;
SELECT COUNT(*) FROM money_tracker.transactions;
SELECT * FROM money_tracker.transactions
WHERE id = 134;
DESCRIBE money_tracker.transactions;
