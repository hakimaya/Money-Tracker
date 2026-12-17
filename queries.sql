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
WHERE amount >= 500;