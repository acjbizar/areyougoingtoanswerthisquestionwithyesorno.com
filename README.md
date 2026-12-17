# [Are you going to answer this question with yes or no?](https://areyougoingtoanswerthisquestionwithyesorno.com/)

Interactive Internet artwork, 2012.

![Screenshot.](https://netplasticism.com/images/screenshot-1024x768-60.jpg)

## Implementation

The artwork retains its original question, Tulpen One typography, Yes/No options, custom URL-path answers and cumulative counts. The existing `answer` table is used for both prepared inserts and count queries; historical records are unchanged. New answers retain their timestamps and lowercased URL paths, but no longer store server/request metadata (the existing column receives a serialized empty array). Query strings are excluded from answers, and custom labels and links are safely escaped and encoded. If the database is unavailable, the artwork remains visible and unavailable counts are shown as an em dash rather than zero. Answer pages are not cached. Local database configuration is retained, and the obsolete analytics script is removed.
