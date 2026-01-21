<?php
/** 
 * Endpoint class
 * 
 * This class handles get methods for all of the author data including requests for
 * content_id, author_id, alongside a search function and a pagination feature 
 * 
 * @author Will Doney
 * 
 * @version Assesment 1
 */
class Author extends Endpoint
{
    // returns all of the author table data
    protected function get()
    {
        $db = new Database('db/chi2023.sqlite');
        $sql = 'SELECT author.id AS author_id,
                    author.name
                FROM author
                JOIN content_has_author ON author.id = content_has_author.author';
        $params = [];

        // Validate parameters 
        foreach ($_GET as $key => $value) {
            if (!in_array($key, ['content_id', 'author_id', 'search', 'page'])) {
                throw new ClientError("Invalid parameter: $key", 400);
            }
        }

         // Handle author_id filter
         if (isset($_GET['author_id'])) {
            if (!is_numeric($_GET['author_id'])) {
                throw new ClientError('Invalid author_id', 400);
            }
            $sql .= ' WHERE author.id = :author_id';
            $params[':author_id'] = $_GET['author_id'];
        }

        // Handle content_id filter
        if (isset($_GET['content_id'])) {
            if (!is_numeric($_GET['content_id'])) {
                throw new ClientError('Invalid content_id', 400);
            }
            if (isset($_GET['author_id'])) {
                $sql .= ' AND';
            } else {
                $sql .= ' WHERE';
            }

            $sql .= ' content_has_author.content = :content_id';
            $params[':content_id'] = $_GET['content_id'];
        }

        //HAndle search filter
        if (isset($_GET['search'])) {
            $sql .= ' WHERE author.name LIKE :search 
            OR author.id LIKE :search';
            $params[':search'] = '%' . $_GET['search'] . '%';
        }

        // Handle page number filter
        if (isset($_GET['page'])) {
            $offset = ($_GET['page'] - 1) * 10;
            $sql .= ' LIMIT 10 OFFSET :offset';
            $params[':offset'] = $offset;
        }

        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }
}