<?php
/** 
 * Endpoint class
 * 
 * This class handles get methods for all of the content data including requests for
 * content_id, author_id, alongside a search function and a pagination feature 
 * 
 * @author Will Doney
 * 
 * @version Assesment 1
 */
class Content extends Endpoint
{
    protected function get()
    {
        $db = new Database('db/chi2023.sqlite');
        $sql = 'SELECT content.id AS content_id,
                    content.title,
                    content.abstract,
                    content.doi_link,
                    content.preview_video,
                    type.name AS type,
                    award.name AS award
                  FROM content
                  JOIN type ON content.type = type.id
                  JOIN content_has_award ON content.id = content_has_award.content
                  JOIN award ON content_has_award.award = award.id';
        $params = [];

        // Validate parameters 
        foreach ($_GET as $key => $value) {
            if (!in_array($key, ['content_id', 'author_id', 'search', 'page'])) {
                throw new ClientError("Invalid parameter: $key", 400);
            }
        }

        //Handle content_id
        if (isset($_GET['content_id'])) {
            if (!is_numeric($_GET['content_id'])) {
                throw new ClientError('Invalid content_id', 400);
            }
            $sql .= ' WHERE content.id = :content_id';
            $params[':content_id'] = $_GET['content_id'];
        }

        //Handle author_id
        if (isset($_GET['author_id'])) {
            if (!is_numeric($_GET['author_id'])) {
                throw new ClientError('Invalid author_id', 400);
            }
            if (isset($_GET['content_id'])) {
                $sql .= ' AND';
            } else {
                $sql .= ' WHERE';
            }

            $sql .= ' content.id IN (
                SELECT content
                FROM content_has_author
                WHERE author = :author_id
            )';
            $params[':author_id'] = $_GET['author_id'];
        }

        $whereAdded = false;
        //HAndle search filter
        if (isset($_GET['search'])) {
            $sql .= ' WHERE content.title LIKE :search 
            OR content.abstract LIKE :search 
            OR content.id LIKE :search';
            $params[':search'] = '%' . $_GET['search'] . '%';
        }

        // Handle page number
        if (isset($_GET['page'])) {
            $offset = ($_GET['page'] - 1) * 10;
            $sql .= ' LIMIT 10 OFFSET :offset';
            $params[':offset'] = $offset;
        }

  
        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }
}