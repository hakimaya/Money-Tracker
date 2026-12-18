-- Active: 1796988206254@@127.0.0.1@3306
USE money_tracker;
SELECT DATABASE();
-- Afficher toutes les transactions
SELECT transaction_data FROM money_tracker.transactions;
-- Afficher uniquement les revenus
SELECT * FROM money_tracker.transactions
WHERE type = 'income';
-- Afficher uniquement les dépenses
SELECT * FROM money_tracker.transactions
WHERE type = 'expense';
-- Afficher les transactions dont le montant dépasse 500 DH
SELECT * FROM money_tracker.transactions
WHERE amount > 500;
-- Afficher les transactions entre le 1er et le 30 novembre 2026
SELECT * FROM money_tracker.transactions
WHERE transaction_data BETWEEN '2026-11-01' AND '2026-11-30';
-- Afficher les transactions de la catégorie Transport
SELECT * FROM money_tracker.transactions
WHERE categoryid = 2;
-- Rechercher les transactions contenant le mot "loyer" dans la description
SELECT * FROM money_tracker.transactions
WHERE description LIKE 'loyer%';
-- Trier les transactions de la plus récente à la plus ancienne
SELECT * FROM money_tracker.transactions
ORDER BY transaction_data DESC;
-- Trier les transactions de la plus ancienne à la plus récente
SELECT * FROM money_tracker.transactions
ORDER BY transaction_data;
-- Trier les transactions par montant croissant
SELECT * FROM money_tracker.transactions
ORDER BY amount;
-- Trier les transactions par montant décroissant
SELECT * FROM money_tracker.transactions
ORDER BY amount DESC;
-- Afficher les 5 transactions ayant les montants les plus élevés
SELECT * FROM money_tracker.transactions
ORDER BY amount DESC LIMIT 5;
-- Afficher les 10 dernières transactions enregistrées selon leur ID
SELECT * FROM money_tracker.transactions
ORDER BY iD DESC LIMIT 10;
-- Calculer le total des revenus
SELECT SUM(amount)
AS total 
FROM money_tracker.transactions
WHERE type = 'income';
-- Calculer le total des dépenses
SELECT SUM(amount)
AS total FROM money_tracker.transactions
WHERE type = 'expense';
-- Calculer le solde total
SELECT 
SUM (CASE WHEN type = 'expense'THEN amount ELSE 0 END)
-
SUM(CASE WHEN type = 'income'THEN amount ELSE 0 END)
AS balance
FROM money_tracker.transactions;
-- Calculer le nombre total de transactions
SELECT COUNT(*) AS total_transactions
FROM money_tracker.transactions;
-- Calculer la moyenne des dépenses
SELECT ROUND(AVG(amount), 2) AS average_expenses
FROM money_tracker.transactions
WHERE type = 'expense';
-- Trouver la dépense la plus élevée
SELECT MAX(amount) AS max_expense
FROM money_tracker.transactions
WHERE type = 'expense';
-- Trouver la dépense la moins élevée
SELECT MIN(amount) AS min_expense
FROM money_tracker.transactions
WHERE type = 'expense';
-- Calculer le total des dépenses du mois de novembre 2026
SELECT SUM(amount) AS monthly_expenses
FROM money_tracker.transactions
WHERE type = 'expense'
AND transaction_data BETWEEN '2026-11-01' AND '2026-11-30';